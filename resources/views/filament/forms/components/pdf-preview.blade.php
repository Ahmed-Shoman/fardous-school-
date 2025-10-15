@php
    $userId = $getState();
@endphp

@if($userId)
    <div class="rounded-lg border border-gray-300 dark:border-gray-600 overflow-hidden bg-white shadow-sm">
        <iframe 
            src="{{ route('absence-warning.preview', ['userId' => $userId]) }}" 
            class="w-full" 
            style="height: 900px;"
            frameborder="0"
        ></iframe>
    </div>
@else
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
@endif
