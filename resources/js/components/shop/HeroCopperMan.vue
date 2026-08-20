<template>
    <div ref="containerEl" class="relative h-full w-full">
        <canvas
            ref="canvasEl"
            class="h-full w-full touch-none"
            :class="canInteract ? (isDragging ? 'cursor-grabbing' : 'cursor-grab') : 'cursor-default'"
        />

    </div>
</template>

<script setup>
import { onBeforeUnmount, onMounted, ref } from 'vue';

import * as THREE from 'three';
import { GLTFLoader } from 'three/addons/loaders/GLTFLoader.js';
import { DRACOLoader } from 'three/addons/loaders/DRACOLoader.js';

const containerEl = ref(null);
const canvasEl = ref(null);
const canInteract = ref(false);
const isDragging = ref(false);

let renderer;
let scene;
let camera;
let animationFrameId;
let resizeObserver;

let modelRoot;
let dracoLoaderInstance;
let clock;
let finalCameraZ = 4;
let prefersReducedMotion = false;
let introComplete = false;
let pointerTarget = null;

let isPointerDown = false;
let lastPointerX = 0;
let lastPointerY = 0;
let targetRotX = 0;
let targetRotY = 0;
let currentRotX = 0;
let currentRotY = 0;

const INTRO_DURATION = 1.4;
const START_CAMERA_Z = 14;
const SPIN_REVOLUTIONS = 3;
const ROTATE_SPEED = 0.006;
const MAX_TILT = Math.PI / 5;

function easeOutCubic(t) {
    return 1 - Math.pow(1 - t, 3);
}

function easeOutBack(t) {
    const c1 = 1.70158;
    const c3 = c1 + 1;
    return 1 + c3 * Math.pow(t - 1, 3) + c1 * Math.pow(t - 1, 2);
}

const SAND = new THREE.Color(0xc4a06e);

function applySandstoneLook(root) {
    root.traverse((obj) => {
        if (!obj.isMesh || !obj.material) return;

        const materials = Array.isArray(obj.material) ? obj.material : [obj.material];
        for (const m of materials) {
            if (!m) continue;

            m.color?.copy(SAND);
            if (m.emissive) {
                m.emissive.set(0x000000);
                m.emissiveIntensity = 0;
            }
            if ('metalness' in m) m.metalness = 0.04;
            if ('roughness' in m) m.roughness = 0.72;
            if (m.map) {
                m.map.colorSpace = THREE.SRGBColorSpace;
            }
            m.needsUpdate = true;
        }
    });
}

function enableInteraction() {
    introComplete = true;
    canInteract.value = true;
}

function onPointerDown(event) {
    if (!introComplete || !modelRoot) return;

    isPointerDown = true;
    isDragging.value = true;
    lastPointerX = event.clientX;
    lastPointerY = event.clientY;
    pointerTarget = event.currentTarget;
    pointerTarget?.setPointerCapture?.(event.pointerId);
}

function onPointerMove(event) {
    if (!isPointerDown || !introComplete) return;

    const dx = event.clientX - lastPointerX;
    const dy = event.clientY - lastPointerY;
    lastPointerX = event.clientX;
    lastPointerY = event.clientY;

    targetRotY += dx * ROTATE_SPEED;
    targetRotX += dy * ROTATE_SPEED;
    targetRotX = Math.max(-MAX_TILT, Math.min(MAX_TILT, targetRotX));
}

function endPointerInteraction(event) {
    if (!isPointerDown) return;

    isPointerDown = false;
    isDragging.value = false;
    pointerTarget?.releasePointerCapture?.(event.pointerId);
    pointerTarget = null;
}

function disposeModel(root) {
    if (!root) return;

    root.traverse((obj) => {
        if (!obj.isMesh) return;

        if (obj.geometry) obj.geometry.dispose?.();

        const materials = Array.isArray(obj.material) ? obj.material : [obj.material];
        for (const m of materials) {
            if (!m) continue;

            // Dispose textures if present.
            if (m.map) m.map.dispose?.();
            if (m.lightMap) m.lightMap.dispose?.();
            if (m.aoMap) m.aoMap.dispose?.();
            if (m.emissiveMap) m.emissiveMap.dispose?.();
            if (m.specularMap) m.specularMap.dispose?.();
            if (m.normalMap) m.normalMap.dispose?.();
            if (m.bumpMap) m.bumpMap.dispose?.();

            m.dispose?.();
        }
    });
}

onMounted(async () => {
    if (!containerEl.value || !canvasEl.value) return;

    prefersReducedMotion =
        window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    renderer = new THREE.WebGLRenderer({
        canvas: canvasEl.value,
        alpha: true,
        antialias: true,
        powerPreference: 'high-performance',
    });

    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.setClearColor(0x000000, 0);
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.15;

    scene = new THREE.Scene();

    camera = new THREE.PerspectiveCamera(35, 1, 0.01, 100);
    camera.position.set(0, 0.25, START_CAMERA_Z);
    camera.lookAt(0, 0, 0);

    const hemi = new THREE.HemisphereLight(0xffe8c8, 0x8a6a45, 1.15);
    scene.add(hemi);

    const ambient = new THREE.AmbientLight(0xffe4c4, 0.85);
    scene.add(ambient);

    const key = new THREE.DirectionalLight(0xfff4e0, 2.4);
    key.position.set(2.2, 4.5, 5.5);
    scene.add(key);

    const fill = new THREE.DirectionalLight(0xe8d4b0, 0.9);
    fill.position.set(-4, 1.8, 3.5);
    scene.add(fill);

    const rim = new THREE.DirectionalLight(0xd4b896, 0.7);
    rim.position.set(-1, 3, -4);
    scene.add(rim);

    clock = new THREE.Clock();

    const resize = () => {
        if (!containerEl.value) return;

        const rect = containerEl.value.getBoundingClientRect();
        const width = Math.max(1, rect.width);
        const height = Math.max(1, rect.height);

        camera.aspect = width / height;
        camera.updateProjectionMatrix();
        renderer.setSize(width, height, false);
    };

    resizeObserver = new ResizeObserver(resize);
    resizeObserver.observe(containerEl.value);
    resize();

    const canvas = canvasEl.value;
    canvas.addEventListener('pointerdown', onPointerDown);
    canvas.addEventListener('pointermove', onPointerMove);
    canvas.addEventListener('pointerup', endPointerInteraction);
    canvas.addEventListener('pointercancel', endPointerInteraction);

    const loader = new GLTFLoader();

    dracoLoaderInstance = new DRACOLoader();
    dracoLoaderInstance.setDecoderPath('https://www.gstatic.com/draco/versioned/decoders/1.5.7/');
    dracoLoaderInstance.setDecoderConfig({ type: 'js' });
    loader.setDRACOLoader(dracoLoaderInstance);

    const baseUrl = import.meta.env.BASE_URL ?? '/';
    const normalizedBaseUrl = baseUrl.endsWith('/') ? baseUrl : `${baseUrl}/`;
    const glbUrl = `${normalizedBaseUrl}images/copper-man.glb`;

    try {
        const glb = await new Promise((resolve, reject) => {
            loader.load(
                glbUrl,
                (gltf) => resolve(gltf),
                undefined,
                (err) => reject(err),
            );
        });

        modelRoot = glb.scene;
        applySandstoneLook(modelRoot);
        scene.add(modelRoot);

        // Center the model so Y-axis flips happen around its real center.
        const box = new THREE.Box3().setFromObject(modelRoot);
        const center = box.getCenter(new THREE.Vector3());
        modelRoot.position.sub(center);

        box.setFromObject(modelRoot);
        const size = box.getSize(new THREE.Vector3());
        const maxDim = Math.max(size.x, size.y, size.z) || 1;

        const targetMaxDim = 2.25;
        const scale = targetMaxDim / maxDim;
        modelRoot.scale.setScalar(scale);

        box.setFromObject(modelRoot);
        const scaledSize = box.getSize(new THREE.Vector3());
        const scaledMax = Math.max(scaledSize.x, scaledSize.y, scaledSize.z) || 1;
        const radius = scaledMax * 0.7;
        finalCameraZ = radius / Math.tan(((camera.fov * Math.PI) / 180) * 0.5) * 0.75;

        camera.position.set(0, scaledSize.y * 0.05, START_CAMERA_Z);
        camera.lookAt(0, 0, 0);

        if (prefersReducedMotion) {
            camera.position.z = finalCameraZ;
            enableInteraction();
        }
    } catch (e) {
        console.error('Failed to load GLB for hero:', e);
    }

    const animate = () => {
        const elapsed = clock.getElapsedTime();

        if (modelRoot && !prefersReducedMotion) {
            if (!introComplete && elapsed < INTRO_DURATION) {
                const t = elapsed / INTRO_DURATION;
                const eased = easeOutBack(t);

                // Spin horizontally (X-axis) while approaching.
                modelRoot.rotation.x = (1 - eased) * Math.PI * 2 * SPIN_REVOLUTIONS;

                // Camera zooms in from far to final position.
                camera.position.z = START_CAMERA_Z + (finalCameraZ - START_CAMERA_Z) * eased;
                camera.lookAt(0, 0, 0);
            } else if (!introComplete) {
                modelRoot.rotation.x = 0;
                camera.position.z = finalCameraZ;
                camera.lookAt(0, 0, 0);
                enableInteraction();
            }

            if (introComplete) {
                currentRotX += (targetRotX - currentRotX) * 0.14;
                currentRotY += (targetRotY - currentRotY) * 0.14;

                const idleX = isPointerDown ? 0 : Math.sin(elapsed * 0.6) * 0.015;
                const idleY = isPointerDown ? 0 : Math.sin(elapsed * 0.4) * 0.01;

                modelRoot.rotation.x = currentRotX + idleX;
                modelRoot.rotation.y = currentRotY + idleY;
            }
        } else if (modelRoot && prefersReducedMotion && introComplete) {
            currentRotX += (targetRotX - currentRotX) * 0.14;
            currentRotY += (targetRotY - currentRotY) * 0.14;
            modelRoot.rotation.x = currentRotX;
            modelRoot.rotation.y = currentRotY;
        }

        renderer.render(scene, camera);
        animationFrameId = requestAnimationFrame(animate);
    };

    animationFrameId = requestAnimationFrame(animate);
});

onBeforeUnmount(() => {
    if (animationFrameId) cancelAnimationFrame(animationFrameId);
    resizeObserver?.disconnect?.();

    const canvas = canvasEl.value;
    if (canvas) {
        canvas.removeEventListener('pointerdown', onPointerDown);
        canvas.removeEventListener('pointermove', onPointerMove);
        canvas.removeEventListener('pointerup', endPointerInteraction);
        canvas.removeEventListener('pointercancel', endPointerInteraction);
    }

    try {
        disposeModel(modelRoot);
    } catch {
        // ignore dispose errors
    }

    if (renderer) {
        renderer.dispose?.();
        renderer.forceContextLoss?.();
    }

    dracoLoaderInstance?.dispose?.();

    modelRoot = null;
    renderer = null;
    scene = null;
    camera = null;
});
</script>

