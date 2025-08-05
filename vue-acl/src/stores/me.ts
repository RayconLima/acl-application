import { defineStore } from 'pinia';
import User from '@/shared/entities/User';
import MeGatewayHttp from '@/infra/gateway/MeGatewayHttp';

const userGateway = new MeGatewayHttp();
export const useMeStore = defineStore('me', {
  state: () => ({
    me: null as null | User
  }),

  actions: {
    async getMe() {
      return await userGateway.getMe().then((user) => (this.me = user))
    }
  },

  getters: {
    isLoggedIn: (state) => !!state.me
  }
});
