import { defineStore } from 'pinia';
import Permission from '@/shared/entities/Permission';
import { PAGINATION } from '@/types/pagination';
import PermissionGatewayHttp from '@/infra/gateway/PermissionGatewayHttp';

export const usePermissionsStore = defineStore('permissions', {
  state: () => ({
    permissions: [] as Permission[],
    meta: undefined as undefined | PAGINATION
  }),
  getters: {
    permissionCountAll: (state) => state.meta?.total,
    hasPermissions: (state): boolean => state.permissions.length > 0,
  },
  actions: {
    async getPaginate(page: number = 1, filter: string = '', perPage: number = 15): Promise<void> {
      const permissionGateway = new PermissionGatewayHttp();
      await permissionGateway.getPaginate(page, filter, perPage).then((response) => {
        this.permissions = response.permissions;
        this.meta = response.meta;
      });
    },
    async getById(id: string): Promise<Permission> {
      const permissionGateway = new PermissionGatewayHttp();
      return await permissionGateway.getById(id);
    },
    async destroy(id: string): Promise<void> {
      const permissionGateway = new PermissionGatewayHttp();
      permissionGateway.delete(id).then(() => (
        this.permissions = this.permissions.filter((permission) => permission.id !== id)
      ));
    }
  }
});
