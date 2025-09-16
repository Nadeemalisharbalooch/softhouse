<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';

// Breadcrumbs
const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Projects', href: '/projects' },
];

// Inertia form
const project = useForm({
  title: '',
  description: '',
  link: '',
  image: null as File | null,
});

// Submit handler
const handleSubmit = () => {
  const formData = new FormData();
  formData.append('title', project.title);
  formData.append('description', project.description);
  formData.append('link', project.link);
  if (project.image) formData.append('image', project.image);

  project.post('/projects', {
    data: formData,
    forceFormData: true,
  });
};

// Handle file input
const handleFileChange = (event: Event) => {
  const target = event.target as HTMLInputElement;
  if (target.files && target.files[0]) {
    project.image = target.files[0];
  }
};
</script>

<template>
  <Head title="Projects" />

  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="p-4">
      <form @submit.prevent="handleSubmit" class="space-y-4">

        <!-- Project Title -->
        <div>
          <label for="title" class="block mb-1 font-medium">Project Title</label>
          <input
            id="title"
            type="text"
            v-model="project.title"
            placeholder="Enter project title"
            class="w-full border rounded px-3 py-2"
          />
          <p v-if="project.errors.title" class="text-red-500 text-sm mt-1">{{ project.errors.title }}</p>
        </div>

        <!-- Project Description -->
        <div>
          <label for="description" class="block mb-1 font-medium">Project Description</label>
          <input
            id="description"
            type="text"
            v-model="project.description"
            placeholder="Enter project description"
            class="w-full border rounded px-3 py-2"
          />
          <p v-if="project.errors.description" class="text-red-500 text-sm mt-1">{{ project.errors.description }}</p>
        </div>

        <!-- Project Link -->
        <div>
          <label for="link" class="block mb-1 font-medium">Project Link</label>
          <input
            id="link"
            type="text"
            v-model="project.link"
            placeholder="Enter project link"
            class="w-full border rounded px-3 py-2"
          />
          <p v-if="project.errors.link" class="text-red-500 text-sm mt-1">{{ project.errors.link }}</p>
        </div>

        <!-- Project Image -->
        <div>
          <label for="image" class="block mb-1 font-medium">Project Image</label>
          <input
            id="image"
            type="file"
            @change="handleFileChange"
            class="w-full border rounded px-3 py-2"
          />
          <p v-if="project.errors.image" class="text-red-500 text-sm mt-1">{{ project.errors.image }}</p>
        </div>

        <!-- Submit Button -->
        <div>
          <button
            type="submit"
            :disabled="project.processing"
            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 disabled:opacity-50"
          >
            <span v-if="project.processing">Saving...</span>
            <span v-else>Save Project</span>
          </button>
        </div>

      </form>
    </div>
  </AppLayout>
</template>
