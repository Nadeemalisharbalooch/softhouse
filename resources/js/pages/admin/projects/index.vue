<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { type BreadcrumbItem } from '@/types';
import { ref } from 'vue';

// Breadcrumbs
const breadcrumbs: BreadcrumbItem[] = [
  { title: 'Projects', href: '/projects' },
];

// Dummy projects list (replace with Inertia props)
const projects = ref([
  { id: 1, title: 'Project A', description: 'Description A', link: 'http://example.com', image: '' },
  { id: 2, title: 'Project B', description: 'Description B', link: 'http://example.com', image: '' },
  { id: 3, title: 'Project C', description: 'Description C', link: 'http://example.com', image: '' },
]);
</script>

<template>
  <Head title="Projects" />

  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="p-4">
      <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-semibold">Projects</h1>
        <Link
          href="/projects/create"
          class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700"
        >
          + Create Project
        </Link>
      </div>

      <div class="overflow-x-auto rounded-lg bg-white shadow">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Link</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <tr v-for="(project, index) in projects" :key="project.id">
              <td class="px-6 py-4 whitespace-nowrap">{{ index + 1 }}</td>
              <td class="px-6 py-4 whitespace-nowrap">{{ project.title }}</td>
              <td class="px-6 py-4 whitespace-nowrap">{{ project.description }}</td>
              <td class="px-6 py-4 whitespace-nowrap">
                <a :href="project.link" target="_blank" class="text-blue-600 hover:underline">{{ project.link }}</a>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <Link
                  :href="`/projects/${project.id}/edit`"
                  class="text-indigo-600 hover:text-indigo-900 mr-2"
                >
                  Edit
                </Link>
                <button class="text-red-600 hover:text-red-900">Delete</button>
              </td>
            </tr>
            <tr v-if="projects.length === 0">
              <td colspan="5" class="px-6 py-4 text-center text-gray-500">No projects found.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </AppLayout>
</template>
