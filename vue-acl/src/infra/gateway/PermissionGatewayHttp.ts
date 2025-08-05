import Permission from '@/shared/entities/Permission';
import HttpClientAdapter from "@/infra/http/HttpClientAdapter";
import { PAGINATION } from "@/types/pagination";

export default class PermissionGatewayHttp {
  async getPaginate(
    page    : number = 1,
    filter  : string = "",
    perPage : number = 15
  ): Promise<{ permissions: Permission[]; meta: PAGINATION }> {
    const httpAdapter = new HttpClientAdapter();
    let url           = `/permissions?page=${page}&per_page=${perPage}`;
    if (filter.trim() !== "") {
      url += `&filter=${filter}`;
    }
    const response                    = await httpAdapter.withAuthorization().get(url);
    const permissionsData             = response.data.data;
    const permissions: Permission[]   = permissionsData.map((permissionData: any) => {
      const { id, name, description } = permissionData;
      return new Permission(id, name, description);
    });
    return { permissions, meta: { ...response.data.meta } };
  }

  async getById(id: string): Promise<Permission> {
    const httpAdapter     = new HttpClientAdapter();
    const response        = await httpAdapter.withAuthorization().get(`/permissions/${id}`);
    const { name, description } = await response.data.data;
    return new Permission(id, name, description);
  }

  async delete(id: string): Promise<boolean> {
    const httpAdapter = new HttpClientAdapter();
    return await httpAdapter
      .withAuthorization()
      .delete(`/permissions/${id}`)
      .then(() => true)
      .catch(() => false);
  }
}
