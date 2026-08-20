export const STAFF_ROLES = ['manager', 'super-admin'];

export function isStaffRole(roles) {
    return roles.some((role) => STAFF_ROLES.includes(role));
}

/** Filament lives outside the Vue router — use a full navigation. */
export function goToAdminDashboard() {
    window.location.assign('/admin');
}
