@php
    $userId = $getState();
    $previewUrl = $userId ? route('absence-warning.preview', ['userId' => $userId]) : '';
@endphp

<div 
    x-data="{ 
        userId: @js($userId),
        previewUrl: @js($previewUrl)
    }"
    x-init="
        $wire.$watch('data.user_id', value => {
            userId = value;
            if (value) {
                previewUrl = '{{ route('absence-warning.preview', ['userId' => '__USER_ID__']) }}'.replace('__USER_ID__', value);
                $refs.pdfFrame.src = previewUrl;
            }
        })
    "
>
    <template x-if="userId">
        <div>
            <div class="rounded-lg border border-gray-300 dark:border-gray-600 overflow-hidden bg-white shadow-sm mb-4">
                <iframe 
                    x-ref="pdfFrame"
                    :src="previewUrl"
                    class="w-full" 
                    style="height: 800px;"
                    frameborder="0"
                ></iframe>
            </div>
            <div class="flex gap-3 justify-center">
                <a :href="previewUrl" 
                   target="_blank"
                   class="inline-flex items-center gap-2 px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    فتح PDF
                </a>
            </div>
        </div>
    </template>
    
    <template x-if="!userId">
        <div class="rounded-lg border-2 border-dashed border-gray-300 dark:border-gray-600 p-12 text-center bg-gray-50 dark:bg-gray-800">
            <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
            </svg>
            <p class="mt-4 text-lg font-medium text-gray-900 dark:text-gray-100">
                اختر طالب لمعاينة الإنذار
            </p>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                سيتم عرض معاينة PDF مباشرة هنا
            </p>
        </div>
    </template>
</div>
