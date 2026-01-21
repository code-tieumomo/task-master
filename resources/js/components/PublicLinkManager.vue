<script setup lang="ts">
import { ref } from 'vue';
import axios from 'axios';
import { CopyIcon, EyeIcon, EyeOffIcon, Link2Icon, RefreshCwIcon, TrashIcon } from 'lucide-vue-next';
import { toast } from 'vue-sonner';
import { useConfirm } from '@/composables/useConfirm';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Switch } from '@/components/ui/switch';

interface PublicLink {
    token: string;
    url: string;
    expires_at: string | null;
    has_password: boolean;
    is_active: boolean;
}

interface Props {
    projectId: number;
    publicLink: PublicLink | null;
}

const props = defineProps<Props>();

const { confirm } = useConfirm();
const linkData = ref<PublicLink | null>(props.publicLink);
const loading = ref(false);
const password = ref('');
const expiresAt = ref(props.publicLink?.expires_at || '');
const isActive = ref(props.publicLink?.is_active ?? true);

const generateLink = async () => {
    loading.value = true;
    try {
        const response = await axios.post(`/projects/${props.projectId}/public-link`, {
            password: password.value || null,
            expires_at: expiresAt.value || null,
        });
        linkData.value = response.data;
        toast.success('Public link generated successfully');
        password.value = '';
    } catch (error) {
        toast.error('Failed to generate public link');
    } finally {
        loading.value = false;
    }
};

const updateLink = async () => {
    if (!linkData.value) return;
    
    loading.value = true;
    try {
        const response = await axios.patch(`/projects/${props.projectId}/public-link`, {
            password: password.value || null,
            expires_at: expiresAt.value || null,
            is_active: isActive.value,
        });
        linkData.value = response.data;
        toast.success('Public link updated successfully');
        password.value = '';
    } catch (error) {
        toast.error('Failed to update public link');
    } finally {
        loading.value = false;
    }
};

const deleteLink = async () => {
    const confirmed = await confirm({
        title: 'Delete Public Link',
        description: 'Are you sure you want to delete this public link? It will no longer be accessible.',
        confirmText: 'Delete',
        variant: 'destructive',
    });

    if (!confirmed) return;

    loading.value = true;
    try {
        await axios.delete(`/projects/${props.projectId}/public-link`);
        linkData.value = null;
        password.value = '';
        expiresAt.value = '';
        toast.success('Public link deleted successfully');
    } catch (error) {
        toast.error('Failed to delete public link');
    } finally {
        loading.value = false;
    }
};

const copyLink = async () => {
    if (!linkData.value) return;
    
    try {
        await navigator.clipboard.writeText(linkData.value.url);
        toast.success('Link copied to clipboard');
    } catch (error) {
        toast.error('Failed to copy link');
    }
};

const toggleActive = async () => {
    isActive.value = !isActive.value;
    await updateLink();
};
</script>

<template>
    <Card>
        <CardHeader>
            <CardTitle class="flex items-center gap-2">
                <Link2Icon class="h-5 w-5" />
                Public Share Link
            </CardTitle>
            <CardDescription>
                Generate a shareable link for clients to view this project
            </CardDescription>
        </CardHeader>
        <CardContent class="space-y-4">
            <div v-if="linkData" class="space-y-4">
                <div class="flex items-center gap-2 rounded-md bg-muted p-3">
                    <Input
                        v-model="linkData.url"
                        readonly
                        class="flex-1 bg-background"
                    />
                    <Button
                        size="icon"
                        variant="outline"
                        @click="copyLink"
                    >
                        <CopyIcon class="h-4 w-4" />
                    </Button>
                </div>

                <div class="flex items-center justify-between rounded-md border p-3">
                    <div class="flex items-center gap-2">
                        <component :is="isActive ? EyeIcon : EyeOffIcon" class="h-4 w-4 text-muted-foreground" />
                        <span class="text-sm font-medium">Link is {{ isActive ? 'active' : 'inactive' }}</span>
                    </div>
                    <Switch
                        :model-value="isActive"
                        @update:model-value="toggleActive"
                        :disabled="loading"
                    />
                </div>

                <div class="space-y-2">
                    <Label for="password">Password Protection (optional)</Label>
                    <Input
                        id="password"
                        v-model="password"
                        type="password"
                        placeholder="Leave empty to remove password"
                    />
                    <p class="text-xs text-muted-foreground">
                        {{ linkData.has_password ? 'Password is currently set' : 'No password set' }}
                    </p>
                </div>

                <div class="space-y-2">
                    <Label for="expires">Expiration Date (optional)</Label>
                    <Input
                        id="expires"
                        v-model="expiresAt"
                        type="datetime-local"
                    />
                    <p v-if="linkData.expires_at" class="text-xs text-muted-foreground">
                        Expires: {{ new Date(linkData.expires_at).toLocaleString() }}
                    </p>
                </div>

                <div class="flex gap-2">
                    <Button
                        @click="updateLink"
                        :disabled="loading"
                        class="flex-1"
                    >
                        <RefreshCwIcon class="mr-2 h-4 w-4" />
                        Update Link
                    </Button>
                    <Button
                        variant="destructive"
                        @click="deleteLink"
                        :disabled="loading"
                    >
                        <TrashIcon class="h-4 w-4" />
                    </Button>
                </div>
            </div>

            <div v-else class="space-y-4">
                <div class="space-y-2">
                    <Label for="new-password">Password Protection (optional)</Label>
                    <Input
                        id="new-password"
                        v-model="password"
                        type="password"
                        placeholder="Set a password"
                    />
                </div>

                <div class="space-y-2">
                    <Label for="new-expires">Expiration Date (optional)</Label>
                    <Input
                        id="new-expires"
                        v-model="expiresAt"
                        type="datetime-local"
                    />
                </div>

                <Button
                    @click="generateLink"
                    :disabled="loading"
                    class="w-full"
                >
                    <Link2Icon class="mr-2 h-4 w-4" />
                    Generate Public Link
                </Button>
            </div>
        </CardContent>
    </Card>
</template>
