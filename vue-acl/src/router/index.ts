import { NavigationGuardNext, RouteLocationNormalized, RouteRecordName, createRouter, createWebHistory } from 'vue-router';
import AuthRoutes from './auth.routes';
import adminRoutes from './admin.routes';
import { useMeStore } from '@/stores/me';
import { NAME_TOKEN } from '@/utils/constants';

const routes = [
  ...AuthRoutes,
  ...adminRoutes,
];

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: routes
});

router.beforeEach(
  async (
    to: RouteLocationNormalized,
    _: RouteLocationNormalized,
    next: NavigationGuardNext
  ) => {
    document.title = String(to.meta.title);
    const meStore   = useMeStore();
    const user      = meStore.me;
    const routeName = to.name
    if (user) return next();

    const token = localStorage.getItem(NAME_TOKEN);
    if (token) {
      await meStore
        .getMe()
        .then(() => {
          if (isRouteAuth(routeName)) {
            return router.push({name: 'admin.home'})
          }
          return next();
        })
        .catch((error) => {
          if (!isRouteAuth(routeName)) {
            return router.push({ name: 'auth.login' });
          }
          throw error;
        });
    } else if (!isRouteAuth(routeName)) {
      next()
      return router.push({ name: 'auth.login' });
    }

    next();
  }
);

function isRouteAuth(routeName: RouteRecordName | null | undefined): boolean {
  return routeName === 'auth.login' || routeName === 'auth.register'
}

export default router;
