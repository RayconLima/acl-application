export default [
  {
    path: '/admin',
    component: () => import('@/ui/layouts/DefaultTemplate.vue'),
    children: [
      {
        path: '',
        name: 'admin.home',
        meta: {
          title: 'Dashboard',
          public: true,
        },
        component: () => import('@/ui/views/HomeView.vue')
      },
      {
        path: 'permissoes',
        children: [
          {
            path: '',
            name: 'admin.permissions.index',
            meta: {
              title: 'Permissões',
              public: true,
            },
            component: () => import('@/ui/views/Permissions/Index.vue')
          },
          {
            path: ':id',
            name: 'admin.permissions.single',
            meta: {
              title: 'Permissão',
              public: true,
            },
            component: () => import('@/ui/views/Permissions/Single.vue')
          },
        ]
      },
      {
        path: 'usuarios',
        children: [
          {
            path: '',
            name: 'admin.users.index',
            meta: {
              title: 'Usuários',
              public: true,
            },
            component: () => import('@/ui/views/Users/Index.vue')
          },
          {
            path: ':id',
            children: [
              {
                path: '',
                name: 'admin.users.single',
                meta: {
                  title: 'Usuário',
                  public: true,
                },
                component: () => import('@/ui/views/Users/Single.vue'),
              },
            ]
          },
        ]
      },
      {
        name: "admin.user.permissions",
        path: "users/permissions",
        meta: {
          title: 'Permissões do usuário',
          public: true,
        },
        component: () => import('@/ui/views/Users/PermissionsOfUser.vue'),
      },
      {
        path: 'perfil',
        name: 'admin.user.me',
        meta: {
          title: 'Perfil',
          public: true,
        },
        component: () => import('@/ui/views/Profile/Me.vue')
      },
    ]
  }
];
