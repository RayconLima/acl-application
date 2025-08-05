// vue-shim.d.ts
import { ImportMeta } from 'vue';

declare module 'vue' {
  interface ImportMeta {
    readonly env: {
      readonly NODE_ENV : 'development' | 'production' | 'test';
      readonly BASE_URL : string;
      readonly API_URL  : string;
      // Adicione outras propriedades conforme necessário
    };
  }
}