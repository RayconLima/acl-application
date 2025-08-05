import { NAME_TOKEN } from '@/utils/constants';
import HttpClientAdapter from '../http/HttpClientAdapter';

export default class AuthGatewayHttp {
  async login(email: string, password: string): Promise<Response> {
    const httpClientAdapter = new HttpClientAdapter();
    return await httpClientAdapter.post('/login', { email, password }).then((response) => {
      localStorage.setItem(NAME_TOKEN, response.data.token);
      return Promise.resolve(response);
    });
  }

  async logout(): Promise<Response> {
    const httpClientAdapter = new HttpClientAdapter();
    return await httpClientAdapter
      .withAuthorization()
      .post('/logout')
      .then((response) => {
        localStorage.removeItem(NAME_TOKEN);
        return Promise.resolve(response);
      });
  }
}
