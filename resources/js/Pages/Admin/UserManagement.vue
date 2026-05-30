<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { CheckCircle2, Plus, Pencil, Trash2, Users } from 'lucide-vue-next';

const props = defineProps({
  users: Array,
  roles: Array,
});

const activeTab = ref('users');

const userForm = useForm({
  id: null,
  name: '',
  email: '',
  password: '',
  roles: [],
});

const deleteForm = useForm({});

const userList = computed(() => props.users);
const roleList = computed(() => props.roles);

const resetUserForm = () => {
  userForm.reset();
  userForm.roles = [];
};

const editUser = (user) => {
  activeTab.value = 'users';
  userForm.id = user.id;
  userForm.name = user.name;
  userForm.email = user.email;
  userForm.password = '';
  userForm.roles = user.roles;
};

const submitUser = () => {
  if (userForm.id) {
    userForm.put(route('admin.user-management.users.update', userForm.id), { preserveScroll: true });
    return;
  }

  userForm.post(route('admin.user-management.users.store'), { preserveScroll: true });
};

const deleteUser = (id) => {
  if (!window.confirm('Delete this user?')) return;
  deleteForm.delete(route('admin.user-management.users.destroy', id), { preserveScroll: true });
};
</script>

<template>
  <Head title="Admin User Management" />

  <AuthenticatedLayout>
    <section class="bg-[#F7F9F9] py-10">
      <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-xl shadow-slate-200/50">
          <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div>
              <p class="text-xs font-black uppercase tracking-[0.35em] text-emerald-600">Admin module</p>
              <h1 class="mt-3 text-4xl font-black text-slate-900">User Management</h1>
              <p class="mt-4 max-w-2xl text-slate-500">Create, update, and manage user accounts and their roles.</p>
            </div>
            <div class="inline-flex items-center gap-3 rounded-full bg-emerald-50 px-5 py-3 text-sm font-semibold text-emerald-700 shadow-sm">
              <CheckCircle2 class="h-5 w-5" />
              Admin-only content
            </div>
          </div>

          <div class="mt-10 grid gap-8 xl:grid-cols-[1.3fr_0.9fr]">
            <div class="space-y-8">
              <div class="space-y-4">
                <div class="rounded-[1.75rem] bg-slate-50 p-6 shadow-sm">
                  <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                      <h2 class="text-2xl font-black text-slate-900">Users</h2>
                      <p class="mt-2 text-sm text-slate-500">Manage user accounts and role assignments.</p>
                    </div>
                    <span class="rounded-full bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm">{{ userList.length }} total</span>
                  </div>

                  <div class="mt-6 overflow-hidden rounded-[1.75rem] border border-slate-200 bg-white">
                    <table class="min-w-full text-left text-sm text-slate-700">
                      <thead class="bg-slate-100 text-slate-500">
                        <tr>
                          <th class="px-5 py-4">Name</th>
                          <th class="px-5 py-4">Email</th>
                          <th class="px-5 py-4">Roles</th>
                          <th class="px-5 py-4">Verified</th>
                          <th class="px-5 py-4">Actions</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr v-for="user in userList" :key="user.id" class="border-t border-slate-200">
                          <td class="px-5 py-4 font-semibold text-slate-900">{{ user.name }}</td>
                          <td class="px-5 py-4 text-slate-500">{{ user.email }}</td>
                          <td class="px-5 py-4">
                            <div class="flex flex-wrap gap-1">
                              <span v-for="role in user.roles" :key="role" class="rounded-full bg-blue-100 px-2 py-1 text-xs font-semibold text-blue-700">{{ role }}</span>
                            </div>
                          </td>
                          <td class="px-5 py-4">
                            <span :class="user.email_verified_at ? 'rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700' : 'rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-500'">{{ user.email_verified_at ? 'Yes' : 'No' }}</span>
                          </td>
                          <td class="px-5 py-4 text-right">
                            <button type="button" class="mr-3 text-slate-600 hover:text-emerald-700" @click="editUser(user)">
                              <Pencil class="inline h-4 w-4" />
                            </button>
                            <button type="button" class="text-rose-500 hover:text-rose-600" @click="deleteUser(user.id)">
                              <Trash2 class="inline h-4 w-4" />
                            </button>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>

            <div class="space-y-6">
              <div class="rounded-[1.75rem] bg-slate-50 p-6 shadow-sm">
                <div class="flex items-center justify-between gap-4">
                  <div>
                    <h2 class="text-2xl font-black text-slate-900">User details</h2>
                    <p class="mt-2 text-sm text-slate-500">Add or edit the selected user below.</p>
                  </div>
                  <button type="button" class="rounded-full bg-white px-4 py-2 text-xs font-semibold uppercase tracking-[0.3em] text-slate-700 shadow-sm" @click="resetUserForm()">New User</button>
                </div>

                <form @submit.prevent="submitUser()" class="space-y-4">
                  <div class="grid gap-4 sm:grid-cols-2">
                    <label class="block">
                      <span class="text-sm font-semibold text-slate-700">Name</span>
                      <input v-model="userForm.name" type="text" class="mt-2 w-full rounded-3xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none focus:border-emerald-500" />
                    </label>
                    <label class="block">
                      <span class="text-sm font-semibold text-slate-700">Email</span>
                      <input v-model="userForm.email" type="email" class="mt-2 w-full rounded-3xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none focus:border-emerald-500" />
                    </label>
                  </div>

                  <label class="block">
                    <span class="text-sm font-semibold text-slate-700">Password</span>
                    <input v-model="userForm.password" type="password" class="mt-2 w-full rounded-3xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none focus:border-emerald-500" :placeholder="userForm.id ? 'Leave blank to keep current' : ''" />
                  </label>

                  <label class="block">
                    <span class="text-sm font-semibold text-slate-700">Roles</span>
                    <div class="mt-2 grid grid-cols-2 gap-2">
                      <label v-for="role in roleList" :key="role" class="flex items-center">
                        <input v-model="userForm.roles" :value="role" type="checkbox" class="mr-2" />
                        <span class="text-sm text-slate-700">{{ role }}</span>
                      </label>
                    </div>
                  </label>

                  <div class="flex items-end justify-end">
                    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-full bg-emerald-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-emerald-500/20 transition hover:bg-emerald-700">
                      <Plus class="h-4 w-4" />
                      {{ userForm.id ? 'Update user' : 'Create user' }}
                    </button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </AuthenticatedLayout>
</template>
