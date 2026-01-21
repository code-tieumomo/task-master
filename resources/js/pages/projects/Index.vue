<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { PlusIcon } from 'lucide-vue-next';
import { computed } from 'vue';

import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';

interface Project {
    id: number;
    name: string;
    client_name: string | null;
    description: string | null;
    status: 'planning' | 'in_progress' | 'on_hold' | 'completed';
    start_date: string | null;
    end_date: string | null;
    created_at: string;
}

interface Props {
    projects: Project[];
}

const props = defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
    {
        title: 'Projects',
        href: '/projects',
    },
];

const statusColors = {
    planning: 'bg-blue-500/10 text-blue-500 hover:bg-blue-500/20',
    in_progress: 'bg-green-500/10 text-green-500 hover:bg-green-500/20',
    on_hold: 'bg-yellow-500/10 text-yellow-500 hover:bg-yellow-500/20',
    completed: 'bg-gray-500/10 text-gray-500 hover:bg-gray-500/20',
};

const statusLabels = {
    planning: 'Planning',
    in_progress: 'In Progress',
    on_hold: 'On Hold',
    completed: 'Completed',
};
</script>

<template>
    <Head title="Projects" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Projects</h1>
                    <p class="text-muted-foreground">
                        Manage your projects and tasks
                    </p>
                </div>
                <Link :href="'/projects/create'">
                    <Button>
                        <PlusIcon class="mr-2 h-4 w-4" />
                        New Project
                    </Button>
                </Link>
            </div>

            <div v-if="projects.length === 0" class="flex items-center justify-center rounded-lg border border-dashed p-12">
                <div class="text-center">
                    <h3 class="text-lg font-semibold">No projects yet</h3>
                    <p class="text-sm text-muted-foreground">
                        Get started by creating your first project
                    </p>
                    <Link :href="'/projects/create'">
                        <Button class="mt-4">
                            <PlusIcon class="mr-2 h-4 w-4" />
                            Create Project
                        </Button>
                    </Link>
                </div>
            </div>

            <div v-else class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                <Link
                    v-for="project in projects"
                    :key="project.id"
                    :href="`/projects/${project.id}`"
                >
                    <Card class="cursor-pointer transition-all hover:shadow-md">
                        <CardHeader>
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <CardTitle class="line-clamp-1">{{ project.name }}</CardTitle>
                                    <CardDescription v-if="project.client_name" class="mt-1">
                                        {{ project.client_name }}
                                    </CardDescription>
                                </div>
                                <Badge :class="statusColors[project.status]" variant="secondary">
                                    {{ statusLabels[project.status] }}
                                </Badge>
                            </div>
                        </CardHeader>
                        <CardContent>
                            <p v-if="project.description" class="line-clamp-2 text-sm text-muted-foreground min-h-10">
                                {{ project.description }}
                            </p>
                            <div v-if="project.start_date || project.end_date" class="mt-4 flex items-center gap-2 text-xs text-muted-foreground">
                                <span v-if="project.start_date">
                                    Start: {{ new Date(project.start_date).toLocaleDateString() }}
                                </span>
                                <span v-if="project.start_date && project.end_date">•</span>
                                <span v-if="project.end_date">
                                    End: {{ new Date(project.end_date).toLocaleDateString() }}
                                </span>
                            </div>
                        </CardContent>
                    </Card>
                </Link>
            </div>
        </div>
    </AppLayout>
</template>
