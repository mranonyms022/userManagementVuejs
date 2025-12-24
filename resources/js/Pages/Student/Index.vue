<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import Pagination from '@/Components/Pagination.vue';
defineProps({
    students: {
        type: Object,
        required: true,
    },
});
</script>

<template>
<Head title="Students" />
<AuthenticatedLayout>

    <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div
                    class="overflow-hidden bg-white shadow-sm sm:rounded-lg"
                >
                    <table class="table-auto w-full">
            <thead>
                <tr class="bg-gray-300">
                    <th class="px-4 py-2 text-left">Student Id</th>
                    <th class="px-4 py-2 text-left">Name</th>
                    <th class="px-4 py-2 text-left">Email</th>
                    <th class="px-4 py-2 text-left">Class</th>
                    <th class="px-4 py-2 text-left">Section</th>
                    <th class="px-4 py-2 text-left">Registrtion TimeStamp</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="student in students.data" :key="student.id" class="border-b hover:bg-gray-50">
                    <td class="px-4 py-2">{{ student.id }}</td>
                    <td class="px-4 py-2">{{ student.name }}</td>
                    <td class="px-4 py-2">{{ student.email }}</td>
                    <td class="px-4 py-2">{{ student.class.name }}</td>
                    <td class="px-4 py-2">{{ student.section.name }}</td>
                    <td class="px-4 py-2">{{ student.created_at }}</td>
                </tr>
            </tbody>
        </table>
                </div>
            </div>
        </div>
<pre>{{ students }}</pre>
    <Pagination :links="students.links" />

</AuthenticatedLayout>
</template>
