<footer class="border-t border-[rgba(255,205,5,0.3)] text-center">
    <div class="text-sm font-medium text-center py-[22px] bg-white">
        <p>© {{ date('Y') }} {{ config('constant.short_app_name') }}. All Rights Reserved.</p>
    </div>
</footer>

@push('scripts')
    <script>
        function downloadFromUrl(url) {
            const anchor = document.createElement('a');
            anchor.href = url;
            const filename = url.substring(url.lastIndexOf('/') + 1).split('?')[0];
            anchor.download = filename || 'document.pdf';
            anchor.target = '_blank';
            document.body.appendChild(anchor);
            anchor.click();
            setTimeout(() => {
                document.body.removeChild(anchor);
            }, 100);
            setTimeout(() => {
                if (!navigator.userAgent.match(/(iPhone|iPod|iPad|Android)/)) return;
                window.open(url, '_blank');
            }, 200);
        }
    </script>
@endpush
