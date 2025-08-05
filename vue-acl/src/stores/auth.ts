import AuthGatewayHttp from "@/infra/gateway/AuthGatewayHttp";
import { defineStore } from "pinia";

const authGateway           = new AuthGatewayHttp
export const useAuthStore   = defineStore('auth', {
    state: () => ({}),
    actions: {
        async login(email: string, password: string): Promise<Response> {
            return await authGateway.login(email, password);
        },
        async logout(): Promise<Response> {
            return await authGateway.logout();
        }
    },
});