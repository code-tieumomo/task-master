import { createApp, h } from 'vue';
import ConfirmDialog from '@/components/ConfirmDialog.vue';

export interface ConfirmOptions {
    title?: string;
    description: string;
    confirmText?: string;
    cancelText?: string;
    variant?: 'default' | 'destructive';
}

export function useConfirm() {
    const confirm = (options: ConfirmOptions): Promise<boolean> => {
        return new Promise((resolve) => {
            const container = document.createElement('div');
            document.body.appendChild(container);

            const app = createApp({
                render() {
                    return h(ConfirmDialog, {
                        ...options,
                        open: true,
                        onConfirm: () => {
                            cleanup();
                            resolve(true);
                        },
                        onCancel: () => {
                            cleanup();
                            resolve(false);
                        },
                    });
                },
            });

            const cleanup = () => {
                app.unmount();
                document.body.removeChild(container);
            };

            app.mount(container);
        });
    };

    return { confirm };
}
