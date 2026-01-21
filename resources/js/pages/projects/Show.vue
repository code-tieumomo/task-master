<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { PencilIcon, PlusIcon, Trash2Icon } from 'lucide-vue-next';
import { ref } from 'vue';
import axios from 'axios';

import AppLayout from '@/layouts/AppLayout.vue';
import PublicLinkManager from '@/components/PublicLinkManager.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card } from '@/components/ui/card';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import { Input } from '@/components/ui/input';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { Switch } from '@/components/ui/switch';
import {
  AlertDialog,
  AlertDialogAction,
  AlertDialogCancel,
  AlertDialogContent,
  AlertDialogDescription,
  AlertDialogFooter,
  AlertDialogHeader,
  AlertDialogTitle,
  AlertDialogTrigger,
} from '@/components/ui/alert-dialog';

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
    is_client_visible: boolean;
}

interface Project {
    id: number;
    name: string;
    client_name: string | null;
    description: string | null;
    status: string;
    start_date: string | null;
    end_date: string | null;
}

interface Props {
    project: Project;
    tasks: Task[];
    publicLink: {
        token: string;
        url: string;
        expires_at: string | null;
        has_password: boolean;
        is_active: boolean;
    } | null;
    permissions: {
        canEdit: boolean;
        canDelete: boolean;
    };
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
    {
        title: props.project.name,
        href: `/projects/${props.project.id}`,
    },
];

const taskForm = useForm({
    project_id: props.project.id,
    title: '',
    priority: 'medium' as 'low' | 'medium' | 'high',
    status: 'todo' as 'todo' | 'doing' | 'review' | 'done',
});

const showAddTask = ref(false);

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

const statusOptions = [
    { value: 'todo', label: 'To Do' },
    { value: 'doing', label: 'Doing' },
    { value: 'review', label: 'Review' },
    { value: 'done', label: 'Done' },
];

const priorityOptions = [
    { value: 'low', label: 'Low' },
    { value: 'medium', label: 'Medium' },
    { value: 'high', label: 'High' },
];

const addTask = () => {
    if (!taskForm.title.trim()) {
        return;
    }

    taskForm.post('/tasks', {
        preserveScroll: true,
        onSuccess: () => {
            taskForm.reset();
            showAddTask.value = false;
        },
    });
};

const updateTaskField = async (taskId: number, field: string, value: any) => {
    if (!props.permissions.canEdit) {
        return;
    }

    try {
        await axios.patch(`/tasks/${taskId}/inline`, { field, value });
        // Reload only the tasks data
        router.reload({ only: ['tasks'] });
    } catch (error) {
        console.error('Failed to update task:', error);
    }
};

const deleteTask = (taskId: number) => {
    if (!confirm('Are you sure you want to delete this task?')) {
        return;
    }

    router.delete(`/tasks/${taskId}`, {
        preserveScroll: true,
    });
};

const deleteProject = () => {
    router.delete(`/projects/${props.project.id}`);
};
</script>

<template>
    <Head :title="project.name" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 p-4">
            <div class="flex items-start justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">{{ project.name }}</h1>
                    <p v-if="project.client_name" class="text-muted-foreground">
                        {{ project.client_name }}
                    </p>
                    <p v-if="project.description" class="mt-2 text-sm text-muted-foreground">
                        {{ project.description }}
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <Link v-if="permissions.canEdit" :href="`/projects/${project.id}/edit`">
                        <Button variant="outline">
                            <PencilIcon class="mr-2 h-4 w-4" />
                            Edit
                        </Button>
                    </Link>
                    <AlertDialog>
                        <AlertDialogTrigger as-child>
                            <Button
                                v-if="permissions.canDelete"
                                variant="destructive"
                            >
                                <Trash2Icon class="mr-2 h-4 w-4" />
                                Delete
                            </Button>
                        </AlertDialogTrigger>
                        <AlertDialogContent>
                            <AlertDialogHeader>
                                <AlertDialogTitle>Are you absolutely sure?</AlertDialogTitle>
                                <AlertDialogDescription>
                                    This action cannot be undone. This will permanently delete your project and all of its tasks.
                                </AlertDialogDescription>
                            </AlertDialogHeader>
                            <AlertDialogFooter>
                                <AlertDialogCancel>Cancel</AlertDialogCancel>
                                <AlertDialogAction @click="deleteProject" variant="destructive">Continue</AlertDialogAction>
                            </AlertDialogFooter>
                        </AlertDialogContent>
                    </AlertDialog>
                </div>
            </div>

            <div class="grid gap-4 lg:grid-cols-3">
                <div class="lg:col-span-2">
                    <Card class="flex-1">
                        <div class="px-6">
                            <div class="mb-4 flex items-center justify-between">
                                <h2 class="text-xl font-semibold">Tasks</h2>
                                <Button v-if="permissions.canEdit" @click="showAddTask = !showAddTask">
                                    <PlusIcon class="mr-2 h-4 w-4" />
                                    Add Task
                                </Button>
                            </div>

                    <form v-if="showAddTask" class="mb-4 flex gap-2" @submit.prevent="addTask">
                        <Input
                            v-model="taskForm.title"
                            placeholder="Task title..."
                            class="flex-1"
                        />
                        <Button type="submit" :disabled="taskForm.processing">
                            Add
                        </Button>
                        <Button type="button" variant="outline" @click="showAddTask = false">
                            Cancel
                        </Button>
                    </form>

                    <div class="overflow-x-auto rounded-md border">
                        <Table>
                            <TableHeader>
                                <TableRow>
                                    <TableHead class="w-[35%]">Title</TableHead>
                                    <TableHead class="w-[12%] pl-4">Status</TableHead>
                                    <TableHead class="w-[12%] pl-4">Priority</TableHead>
                                    <TableHead class="w-[13%]">Progress</TableHead>
                                    <TableHead class="w-[10%]">Assignee</TableHead>
                                    <TableHead class="w-[13%] text-center">Client Visible</TableHead>
                                    <TableHead class="w-[5%]"></TableHead>
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                <TableRow v-if="tasks.length === 0">
                                    <TableCell colspan="7" class="text-center text-muted-foreground">
                                        No tasks yet. Click "Add Task" to get started.
                                    </TableCell>
                                </TableRow>
                                <TableRow v-for="task in tasks" :key="task.id">
                                    <TableCell>
                                        <Input
                                            :model-value="task.title"
                                            :readonly="!permissions.canEdit"
                                            class="border-0 px-2 focus-visible:ring-1"
                                            @blur="(e) => updateTaskField(task.id, 'title', (e.target as HTMLInputElement).value)"
                                        />
                                    </TableCell>
                                    <TableCell>
                                        <Select
                                            v-if="permissions.canEdit"
                                            v-model="task.status"
                                            @update:model-value="(value) => updateTaskField(task.id, 'status', value)"
                                        >
                                            <SelectTrigger class="h-7 border-0 px-2 focus:ring-1">
                                                <SelectValue>
                                                    <Badge :class="statusColors[task.status]" variant="secondary">
                                                        {{ statusOptions.find(s => s.value === task.status)?.label }}
                                                    </Badge>
                                                </SelectValue>
                                            </SelectTrigger>
                                            <SelectContent>
                                                <SelectItem
                                                    v-for="option in statusOptions"
                                                    :key="option.value"
                                                    :value="option.value"
                                                >
                                                    <Badge :class="statusColors[option.value as keyof typeof statusColors]" variant="secondary">
                                                        {{ option.label }}
                                                    </Badge>
                                                </SelectItem>
                                            </SelectContent>
                                        </Select>
                                        <Badge v-else :class="statusColors[task.status]" variant="secondary">
                                            {{ statusOptions.find(s => s.value === task.status)?.label }}
                                        </Badge>
                                    </TableCell>
                                    <TableCell>
                                        <Select
                                            v-if="permissions.canEdit"
                                            v-model="task.priority"
                                            @update:model-value="(value) => updateTaskField(task.id, 'priority', value)"
                                        >
                                            <SelectTrigger class="h-7 border-0 px-2 focus:ring-1">
                                                <SelectValue>
                                                    <Badge :class="priorityColors[task.priority]" variant="secondary">
                                                        {{ priorityOptions.find(p => p.value === task.priority)?.label }}
                                                    </Badge>
                                                </SelectValue>
                                            </SelectTrigger>
                                            <SelectContent>
                                                <SelectItem
                                                    v-for="option in priorityOptions"
                                                    :key="option.value"
                                                    :value="option.value"
                                                >
                                                    <Badge :class="priorityColors[option.value as keyof typeof priorityColors]" variant="secondary">
                                                        {{ option.label }}
                                                    </Badge>
                                                </SelectItem>
                                            </SelectContent>
                                        </Select>
                                        <Badge v-else :class="priorityColors[task.priority]" variant="secondary">
                                            {{ priorityOptions.find(p => p.value === task.priority)?.label }}
                                        </Badge>
                                    </TableCell>
                                    <TableCell>
                                        <div class="flex items-center gap-2">
                                            <div class="h-2 flex-1 overflow-hidden rounded-full bg-gray-200">
                                                <div
                                                    class="h-full bg-blue-500 transition-all"
                                                    :style="{ width: `${task.progress}%` }"
                                                ></div>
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
                                    <TableCell class="text-center">
                                        <div class="flex items-center justify-center">
                                            <Switch
                                                :model-value="task.is_client_visible"
                                                :disabled="!permissions.canEdit"
                                                @update:model-value="(value) => updateTaskField(task.id, 'is_client_visible', value)"
                                            />
                                        </div>
                                    </TableCell>
                                    <TableCell>
                                        <Button
                                            v-if="permissions.canEdit"
                                            variant="ghost"
                                            size="icon"
                                            @click="deleteTask(task.id)"
                                        >
                                            <Trash2Icon class="h-4 w-4 text-destructive" />
                                        </Button>
                                    </TableCell>
                                </TableRow>
                            </TableBody>
                        </Table>
                    </div>
                </div>
            </Card>
        </div>

        <div v-if="permissions.canEdit" class="lg:col-span-1">
            <PublicLinkManager
                :project-id="project.id"
                :public-link="publicLink"
            />
        </div>
    </div>
        </div>
    </AppLayout>
</template>
