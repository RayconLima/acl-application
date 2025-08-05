import User from '@/shared/entities/User';
import Permission from '@/shared/entities/Permission';
import HttpClientAdapter from "@/infra/http/HttpClientAdapter";
import { PAGINATION } from "@/types/pagination";

const httpAdapter = new HttpClientAdapter();

export default class UserGatewayHttp {
  async getPaginate(
    page    : number = 1,
    filter  : string = "",
    perPage : number = 15
  ): Promise<{ users: User[]; meta: PAGINATION }> {
    let url           = `/users?page=${page}&per_page=${perPage}`;
    if (filter.trim() !== "") {
      url += `&filter=${filter}`;
    }
    const response              = await httpAdapter.withAuthorization().get(url);
    const usersData             = response.data.data;
    const users: User[]         = usersData.map((userData: any) => {
      const { id, name, email, permissions } = userData;
      const user = new User(id, name, email);
      const permissionsOfUser: Permission[] = permissions.map((permissionData: any) => {
        const { id, name, description } = permissionData;
        return new Permission(id, name, description)
      })
      user.syncPermissions(permissionsOfUser)
      return user;
    });
    return { users, meta: { ...response.data.meta } };
  }

  async getById(id: string): Promise<User> {
    const httpAdapter     = new HttpClientAdapter();
    const response        = await httpAdapter.withAuthorization().get(`/users/${id}`);
    const { name, email } = await response.data.data;
    return new User(id, name, email);
  }

  async delete(id: string): Promise<boolean> {
    const httpAdapter = new HttpClientAdapter();
    return await httpAdapter
      .withAuthorization()
      .delete(`/users/${id}`)
      .then(() => true)
      .catch(() => false);
  }

  async update(id: string,params: object): Promise<Response> {
    return await httpAdapter
      .withAuthorization()
      .put(`/users/${id}`, params)
  }

  async syncPermissions(user: User): Promise<Response> {
    const permissionsIds = user.permissions.map((permission) => permission.id)
    return await httpAdapter.post(`/users/${user.id}/permissions-sync`, { permissions: permissionsIds })
  }
}
