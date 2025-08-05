import { useMeStore } from "@/stores/me"

export const userHasPermission = (permissionName: string): Boolean => {
    const meStore   = useMeStore();
    const user      = meStore.me;
    // if (user.isAdmin) return true;
    let hasPermission = false;
    user?.permissions.map((permission) => {
        if(permission.name === permissionName) {
            hasPermission = true;
        }
    });

    return hasPermission;
};