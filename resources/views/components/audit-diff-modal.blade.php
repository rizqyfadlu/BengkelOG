<div
    x-show="diffModalOpen"
    x-cloak
    @keydown.escape.window="diffModalOpen = false"
    class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
    role="dialog"
    aria-modal="true"
>
    <div
        @click.outside="diffModalOpen = false"
        class="w-full max-w-2xl overflow-hidden rounded-xl border border-line bg-paper shadow-xl"
    >
        <div class="flex items-center justify-between border-b border-line bg-sunken px-5 py-3.5">
            <div>
                <h3 class="text-sm font-semibold text-ink">Detail Perubahan Audit Log</h3>
                <p class="text-xs text-muted" x-text="selectedLog ? selectedLog.action : ''"></p>
            </div>
            <button
                type="button"
                @click="diffModalOpen = false"
                class="rounded-lg border border-line-strong bg-paper px-2.5 py-1 text-xs font-medium text-ink-2 hover:bg-canvas"
            >
                Tutup
            </button>
        </div>

        <div class="max-h-[75vh] space-y-4 overflow-y-auto p-5 text-sm">
            <div class="grid grid-cols-1 gap-3 rounded-lg border border-line bg-sunken p-3.5 text-xs sm:grid-cols-2">
                <div>
                    <span class="text-muted">Aktor / Pengelola:</span>
                    <p class="mt-0.5 font-semibold text-ink" x-text="selectedLog ? selectedLog.actor : '-'"></p>
                </div>
                <div>
                    <span class="text-muted">Waktu Kejadian:</span>
                    <p class="mt-0.5 font-mono text-ink" x-text="selectedLog ? selectedLog.time : '-'"></p>
                </div>
                <div>
                    <span class="text-muted">IP Address:</span>
                    <p class="mt-0.5 font-mono text-ink" x-text="selectedLog ? selectedLog.ip : '-'"></p>
                </div>
                <div>
                    <span class="text-muted">Target / Objek:</span>
                    <p class="mt-0.5 font-mono text-ink" x-text="selectedLog ? (selectedLog.target || '-') : '-'"></p>
                </div>
                <div class="sm:col-span-2">
                    <span class="text-muted">User Agent:</span>
                    <p class="mt-0.5 break-all font-mono text-[11px] text-ink-2" x-text="selectedLog ? (selectedLog.user_agent || 'Tidak tercatat') : '-'"></p>
                </div>
            </div>

            <div>
                <h4 class="mb-2 text-xs font-semibold uppercase tracking-wide text-muted">Perbandingan Data (Old vs New)</h4>
                <template x-if="selectedLog && diffKeys(selectedLog).length > 0">
                    <div class="overflow-x-auto rounded-lg border border-line">
                        <table class="w-full text-left text-xs">
                            <thead class="border-b border-line bg-sunken text-muted">
                                <tr>
                                    <th class="px-3 py-2 font-medium">Field</th>
                                    <th class="px-3 py-2 font-medium text-danger">Data Lama (old_values)</th>
                                    <th class="px-3 py-2 font-medium text-ok">Data Baru (new_values)</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-line font-mono">
                                <template x-for="key in diffKeys(selectedLog)" :key="key">
                                    <tr>
                                        <td class="px-3 py-2 font-semibold text-ink" x-text="key"></td>
                                        <td class="px-3 py-2 bg-danger-soft/40 text-danger break-all" x-text="formatVal(selectedLog.old_values ? selectedLog.old_values[key] : undefined)"></td>
                                        <td class="px-3 py-2 bg-ok-soft/40 text-ok break-all" x-text="formatVal(selectedLog.new_values ? selectedLog.new_values[key] : undefined)"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </template>
                <template x-if="!selectedLog || diffKeys(selectedLog).length === 0">
                    <div class="rounded-lg border border-line bg-sunken px-4 py-3 text-xs text-muted">
                        Tidak ada payload perubahan field (`old_values` / `new_values`) yang tercatat pada entri log ini.
                    </div>
                </template>
            </div>
        </div>
    </div>
</div>
