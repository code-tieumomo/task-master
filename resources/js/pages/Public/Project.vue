<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Badge } from '@/components/ui/badge';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';

interface Task {
    id: number;
    title: string;
    description: string | null;
    phase: string | null;
    priority: 'low' | 'medium' | 'high';
    status: 'todo' | 'doing' | 'review' | 'done';
    assignee?: {
        id: number;
        name: string;
    } | null;
    start_date: string | null;
    due_date: string | null;
    progress: number;
}

interface Project {
    name: string;
    client_name: string | null;
    description: string | null;
    status: string;
}

interface Props {
    project: Project;
    tasks: Task[];
}

defineProps<Props>();

const statusColors = {
    todo: 'bg-gray-500/10 text-gray-500',
    doing: 'bg-blue-500/10 text-blue-500',
    review: 'bg-yellow-500/10 text-yellow-500',
    done: 'bg-green-500/10 text-green-500',
};

const priorityColors = {
    low: 'bg-green-500/10 text-green-500',
    medium: 'bg-yellow-500/10 text-yellow-500',
    high: 'bg-red-500/10 text-red-500',
};

const statusLabels = {
    todo: 'To Do',
    doing: 'Doing',
    review: 'Review',
    done: 'Done',
};

const priorityLabels = {
    low: 'Low',
    medium: 'Medium',
    high: 'High',
};
</script>

<template>
    <Head :title="project.name" />

    <div class="min-h-screen bg-background">
        <div class="container mx-auto p-4 lg:p-8">
            <div class="mb-8">
                <h1 class="text-4xl font-bold tracking-tight">{{ project.name }}</h1>
                <p v-if="project.client_name" class="mt-2 text-lg text-muted-foreground">
                    {{ project.client_name }}
                </p>
                <p v-if="project.description" class="mt-4 text-muted-foreground">
                    {{ project.description }}
                </p>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>Project Tasks</CardTitle>
                    <CardDescription>
                        View the current status and progress of project tasks
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="overflow-x-auto rounded-md border">
                        <Table>
                            <TableHeader>
                                <TableRow>
                                    <TableHead class="w-[35%]">Title</TableHead>
                                    <TableHead class="w-[15%]">Status</TableHead>
                                    <TableHead class="w-[15%]">Priority</TableHead>
                                    <TableHead class="w-[15%]">Progress</TableHead>
                                    <TableHead class="w-[10%]">Assignee</TableHead>
                                    <TableHead class="w-[10%]">Due Date</TableHead>
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                <TableRow v-if="tasks.length === 0">
                                    <TableCell colspan="6" class="text-center text-muted-foreground">
                                        No tasks to display
                                    </TableCell>
                                </TableRow>
                                <TableRow v-for="task in tasks" :key="task.id">
                                    <TableCell>
                                        <div>
                                            <div class="font-medium">{{ task.title }}</div>
                                            <div v-if="task.description" class="text-sm text-muted-foreground">
                                                {{ task.description }}
                                            </div>
                                        </div>
                                    </TableCell>
                                    <TableCell>
                                        <Badge :class="statusColors[task.status]" variant="secondary">
                                            {{ statusLabels[task.status] }}
                                        </Badge>
                                    </TableCell>
                                    <TableCell>
                                        <Badge :class="priorityColors[task.priority]" variant="secondary">
                                            {{ priorityLabels[task.priority] }}
                                        </Badge>
                                    </TableCell>
                                    <TableCell>
                                        <div class="flex items-center gap-2">
                                            <div class="h-2 w-full rounded-full bg-muted">
                                                <div
                                                    class="h-2 rounded-full bg-primary transition-all"
                                                    :style="{ width: `${task.progress}%` }"
                                                />
                                            </div>
                                            <span class="text-sm text-muted-foreground">{{ task.progress }}%</span>
                                        </div>
                                    </TableCell>
                                    <TableCell>
                                        <span v-if="task.assignee" class="text-sm">
                                            {{ task.assignee.name }}
                                        </span>
                                        <span v-else class="text-sm text-muted-foreground">-</span>
                                    </TableCell>
                                    <TableCell>
                                        <span v-if="task.due_date" class="text-sm">
                                            {{ new Date(task.due_date).toLocaleDateString() }}
                                        </span>
                                        <span v-else class="text-sm text-muted-foreground">-</span>
                                    </TableCell>
                                </TableRow>
                            </TableBody>
                        </Table>
                    </div>
                </CardContent>
            </Card>

            <div class="mt-8 text-center text-sm text-muted-foreground">
                <p>This is a read-only view shared by the project team.</p>
            </div>
        </div>
    </div>
</template>
