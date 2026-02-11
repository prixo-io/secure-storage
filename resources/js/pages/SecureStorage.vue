<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';

interface LogEntry {
    id: number;
    operation: 'SET' | 'GET' | 'DELETE';
    key: string;
    value?: string;
    result: unknown;
    timestamp: string;
    error?: string;
}

const key = ref('');
const value = ref('');
const loading = ref(false);
const logs = ref<LogEntry[]>([]);
let logId = 0;

function formatTimestamp(): string {
    return new Date().toLocaleTimeString();
}

async function performOperation(operation: 'SET' | 'GET' | 'DELETE') {
    if (!key.value.trim()) {
        return;
    }

    if (operation === 'SET' && !value.value.trim()) {
        return;
    }

    loading.value = true;

    const endpoints: Record<string, string> = {
        SET: '/secure-storage/set',
        GET: '/secure-storage/get',
        DELETE: '/secure-storage/delete',
    };

    const body: Record<string, string> = { key: key.value };
    if (operation === 'SET') {
        body.value = value.value;
    }

    try {
        const response = await fetch(endpoints[operation], {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
            },
            body: JSON.stringify(body),
        });

        const data = await response.json();

        if (!response.ok) {
            logs.value.unshift({
                id: ++logId,
                operation,
                key: key.value,
                value: operation === 'SET' ? value.value : undefined,
                result: data,
                timestamp: formatTimestamp(),
                error: data.message || `HTTP ${response.status}`,
            });
        } else {
            logs.value.unshift({
                id: ++logId,
                operation,
                key: key.value,
                value: operation === 'SET' ? value.value : undefined,
                result: data,
                timestamp: formatTimestamp(),
            });
        }
    } catch (err) {
        logs.value.unshift({
            id: ++logId,
            operation,
            key: key.value,
            value: operation === 'SET' ? value.value : undefined,
            result: null,
            timestamp: formatTimestamp(),
            error: err instanceof Error ? err.message : 'Unknown error',
        });
    } finally {
        loading.value = false;
    }
}

function clearLog() {
    logs.value = [];
}

function badgeClasses(operation: string): string {
    switch (operation) {
        case 'SET':
            return 'bg-green-600 text-white';
        case 'GET':
            return 'bg-blue-600 text-white';
        case 'DELETE':
            return 'bg-red-600 text-white';
        default:
            return 'bg-gray-600 text-white';
    }
}
</script>

<template>
    <Head title="Secure Storage">
        <link rel="preconnect" href="https://rsms.me/" />
        <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
    </Head>
    <div
        class="flex min-h-screen flex-col items-center bg-[#FDFDFC] p-6 text-[#1b1b18] lg:justify-center lg:p-8 dark:bg-[#0a0a0a]"
    >
        <div class="w-full max-w-2xl">
            <div
                class="rounded-lg bg-white p-6 shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] lg:p-8 dark:bg-[#161615] dark:text-[#EDEDEC] dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d]"
            >
                <h1 class="mb-1 text-xl font-medium">Secure Storage</h1>
                <p class="mb-6 text-sm text-[#706f6c] dark:text-[#A1A09A]">
                    Test the NativePHP SecureStorage facade — SET, GET, and DELETE encrypted key-value pairs.
                </p>

                <div class="mb-4 flex flex-col gap-3">
                    <div>
                        <label for="key" class="mb-1 block text-xs font-medium uppercase tracking-wide text-[#706f6c] dark:text-[#A1A09A]">Key</label>
                        <input
                            id="key"
                            v-model="key"
                            type="text"
                            placeholder="e.g. api_token"
                            class="w-full rounded border border-[#e3e3e0] bg-[#FDFDFC] px-3 py-2 text-sm outline-none focus:border-[#1b1b18] dark:border-[#3E3E3A] dark:bg-[#0a0a0a] dark:text-[#EDEDEC] dark:focus:border-[#A1A09A]"
                        />
                    </div>
                    <div>
                        <label for="value" class="mb-1 block text-xs font-medium uppercase tracking-wide text-[#706f6c] dark:text-[#A1A09A]">Value</label>
                        <input
                            id="value"
                            v-model="value"
                            type="text"
                            placeholder="e.g. abc123xyz"
                            class="w-full rounded border border-[#e3e3e0] bg-[#FDFDFC] px-3 py-2 text-sm outline-none focus:border-[#1b1b18] dark:border-[#3E3E3A] dark:bg-[#0a0a0a] dark:text-[#EDEDEC] dark:focus:border-[#A1A09A]"
                        />
                    </div>
                </div>

                <div class="mb-6 flex flex-wrap gap-2">
                    <button
                        :disabled="loading || !key.trim()"
                        class="rounded bg-green-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-green-700 disabled:opacity-50"
                        @click="performOperation('SET')"
                    >
                        SET
                    </button>
                    <button
                        :disabled="loading || !key.trim()"
                        class="rounded bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700 disabled:opacity-50"
                        @click="performOperation('GET')"
                    >
                        GET
                    </button>
                    <button
                        :disabled="loading || !key.trim()"
                        class="rounded bg-red-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-red-700 disabled:opacity-50"
                        @click="performOperation('DELETE')"
                    >
                        DELETE
                    </button>
                </div>

                <div class="flex items-center justify-between border-t border-[#e3e3e0] pt-4 dark:border-[#3E3E3A]">
                    <h2 class="text-sm font-medium">Operation Log</h2>
                    <button
                        v-if="logs.length"
                        class="text-xs text-[#706f6c] underline underline-offset-2 hover:text-[#1b1b18] dark:text-[#A1A09A] dark:hover:text-[#EDEDEC]"
                        @click="clearLog"
                    >
                        Clear log
                    </button>
                </div>

                <div v-if="loading" class="mt-4 flex items-center gap-2 text-sm text-[#706f6c] dark:text-[#A1A09A]">
                    <svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
                    </svg>
                    Processing...
                </div>

                <div v-if="!logs.length && !loading" class="mt-4 text-center text-sm text-[#706f6c] dark:text-[#A1A09A]">
                    No operations yet. Enter a key and click an action above.
                </div>

                <div class="mt-4 flex flex-col gap-3">
                    <div
                        v-for="entry in logs"
                        :key="entry.id"
                        class="rounded border border-[#e3e3e0] p-3 dark:border-[#3E3E3A]"
                    >
                        <div class="mb-2 flex items-center gap-2">
                            <span
                                :class="badgeClasses(entry.operation)"
                                class="inline-block rounded px-2 py-0.5 text-xs font-bold"
                            >
                                {{ entry.operation }}
                            </span>
                            <span class="text-xs text-[#706f6c] dark:text-[#A1A09A]">{{ entry.timestamp }}</span>
                        </div>
                        <div class="mb-1 text-sm">
                            <span class="font-medium">Key:</span> <code class="rounded bg-[#f5f5f3] px-1 py-0.5 text-xs dark:bg-[#1C1C1A]">{{ entry.key }}</code>
                        </div>
                        <div v-if="entry.operation === 'SET'" class="mb-1 text-sm">
                            <span class="font-medium">Value:</span> <code class="rounded bg-[#f5f5f3] px-1 py-0.5 text-xs dark:bg-[#1C1C1A]">{{ entry.value }}</code>
                        </div>
                        <div v-if="entry.error" class="mb-1 text-sm text-red-600 dark:text-red-400">
                            Error: {{ entry.error }}
                        </div>
                        <div class="mt-2">
                            <span class="mb-1 block text-xs font-medium text-[#706f6c] dark:text-[#A1A09A]">Raw response:</span>
                            <pre class="overflow-x-auto rounded bg-[#f5f5f3] p-2 text-xs leading-relaxed dark:bg-[#1C1C1A]">{{ JSON.stringify(entry.result, null, 2) }}</pre>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
