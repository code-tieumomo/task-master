<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { FolderKanbanIcon, ListTodoIcon, UsersIcon } from 'lucide-vue-next';

import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';

import PlaceholderPattern from '../components/PlaceholderPattern.vue';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
];
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div
            class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
        >
            <div>
                <h1 class="text-3xl font-bold tracking-tight">Dashboard</h1>
                <p class="text-muted-foreground">
                    Welcome to your project management dashboard
                </p>
            </div>

            <div class="grid auto-rows-min gap-4 md:grid-cols-3">
                <Link href="/projects">
                    <Card class="cursor-pointer transition-all hover:shadow-md">
                        <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                            <CardTitle class="text-sm font-medium">
                                Projects
                            </CardTitle>
                            <FolderKanbanIcon class="h-4 w-4 text-muted-foreground" />
                        </CardHeader>
                        <CardContent>
                            <div class="text-2xl font-bold">View All</div>
                            <p class="text-xs text-muted-foreground">
                                Manage your projects
                            </p>
                        </CardContent>
                    </Card>
                </Link>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">
                            Tasks
                        </CardTitle>
                        <ListTodoIcon class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">Coming Soon</div>
                        <p class="text-xs text-muted-foreground">
                            All tasks overview
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">
                            Team
                        </CardTitle>
                        <UsersIcon class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">Coming Soon</div>
                        <p class="text-xs text-muted-foreground">
                            Team collaboration
                        </p>
                    </CardContent>
                </Card>
            </div>
            
            <div
                class="relative min-h-[100vh] flex-1 rounded-xl border border-sidebar-border/70 md:min-h-min dark:border-sidebar-border"
            >
                <PlaceholderPattern />
            </div>
        </div>
    </AppLayout>
</template>
