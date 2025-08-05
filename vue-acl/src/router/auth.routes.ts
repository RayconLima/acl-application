export default [
    {
      path: "",
      component: () => import("@/ui/layouts/AuthTemplate.vue"),
      children: [
        {
          path: "/login",
          name: "auth.login",
          meta: {
            title: 'Login',
            public: true,
          },
          component: () => import('@/ui/views/Auth/Login.vue'),
        },
        {
          path: "/cadastrar",
          name: "auth.register",
          meta: {
            title: 'Cadastrar',
            public: true,
          },
          component: () => import('@/ui/views/Auth/Register.vue'),
        },
      ]
    },
  ]