import axios, { AxiosInstance } from "axios";
import HttpClient from "./HttpClient";
import { API_URL, NAME_TOKEN } from "@/utils/constants";

export default class HttpClientAdapter implements HttpClient {
  private axiosInstance: AxiosInstance | null = null;

  constructor() {
    this.axiosInstance = axios.create({
      baseURL: API_URL,
      headers: {
        "Content-Type": "application/json",
      },
    });
  }

  withAuthorization(): this {
    if (this.axiosInstance) {
      const token = localStorage.getItem(NAME_TOKEN);
      this.axiosInstance.defaults.headers.common[
        "Authorization"
      ] = `Bearer ${token}`;
    }
    return this;
  }

  async get(url: string, configs?: object | undefined): Promise<any> {
    return await this.axiosInstance?.get(url, configs);
  }
  async post(
    url: string,
    body: object,
    configs?: object | undefined
  ): Promise<any> {
    return await this.axiosInstance?.post(url, body, configs);
  }
  async put(
    url: string,
    body: object,
    configs?: object | undefined
  ): Promise<any> {
    return await this.axiosInstance?.put(url, body, configs);
  }
  async delete(url: string, configs?: object | undefined): Promise<any> {
    return await this.axiosInstance?.delete(url, configs);
  }
}