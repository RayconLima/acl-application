import { NAME_TOKEN } from '@/utils/constants';
import HttpClientAdapter from '../http/HttpClientAdapter';
import Permission from '@/shared/entities/Permission';
import User from '@/shared/entities/User';

export default class MeGatewayHttp {
  async getMe() {
    const httpAdapter = new HttpClientAdapter();
    const response = await httpAdapter
      .withAuthorization()
      .get('/me')
      .catch((error) => {
        if (error.response.status === 401) {
          localStorage.removeItem(NAME_TOKEN);
        }
      });
    const { id, name, email, permissions } = await response.data.data;
    const permissionsUser: Permission[] = permissions.map((permission: any) => {
      const { id, name, description } = permission;
      return new Permission(id, name, description);
    });
    const user = new User(id, name, email);
    user.syncPermissions(permissionsUser);
    return user;
  }
}
