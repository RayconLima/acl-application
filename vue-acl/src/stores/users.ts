import { defineStore } from 'pinia';
import User from '@/shared/entities/User';
import { PAGINATION } from '@/types/pagination';
import UserGatewayHttp from '@/infra/gateway/UserGatewayHttp';

const userGateway = new UserGatewayHttp();

export const useUsersStore = defineStore('users', {
  state: () => ({
    users: [] as User[],
    user: null as null | User,
    meta: undefined as undefined | PAGINATION
  }),
  getters: {
    userCountAll: (state) => state.meta?.total,
    // user
  },
  actions: {
    async getPaginate(page: number = 1, filter: string = '', perPage: number = 15): Promise<void> {
      await userGateway.getPaginate(page, filter, perPage).then((response) => {
        this.users  = response.users;
        this.meta   = response.meta;
      });
    },
    async getById(id: string): Promise<User> {
      this.user         = await userGateway.getById(id);
    },
    async destroy(id: string): Promise<void> {
      userGateway.delete(id).then(() => (
        this.users = this.users.filter((user) => user.id !== id)
      ));
    },
    addUserInView(user: User): void {
      this.user = user
    },

    addPermissionOfUser(permissions: Permission): void {
      this.user?.addPermission(permissions)
    },

    removePermissionOfUser(permissions: Permission): void {
      const updatePermissions = this.user?.permissions.filter((permission) => permission.id !== permissions.id)
      this.user?.syncPermissions(updatePermissions!)
    },

    async syncPermissions(): Promise<Response> {
      return await userGateway.syncPermissions(this.user!)
    }
  }
});

type PARAMS = {
  name: string;
  email: string;
  password: string;
};

type PARAMS_WITH_ID = {
  id: string;
} & PARAMS;