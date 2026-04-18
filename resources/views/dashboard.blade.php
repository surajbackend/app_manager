@extends('layouts.app')

@section('content')
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .action-btn{
            margin: 0.5rem;
        }
    </style>

    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-2xl font-bold flex items-center gap-2">
                    🚀 Dashboard 
                    <span class="text-emerald-600 text-sm font-medium bg-emerald-100 px-3 py-1 rounded-full">📖 {{ $latestBook['data']['title'] ?? ''}} • Live</span>
                </h2>
                <p class="text-gray-500">Manage all available apps • {{ $totalApps }} Apps • {{ $installed }} Installed</p>
            </div>
            
            <button onclick="openBook2Live()" 
                    class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-2xl flex items-center gap-2 font-semibold shadow">
                <i class="fa-solid fa-book"></i> {{ $latestBook['data']['title'] ?? ''}} • Live (Expense Ledger)
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white shadow p-4 rounded-xl flex items-center gap-4">
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center text-3xl">📦</div>
                <div>
                    <p class="text-3xl font-bold">{{ $totalApps }}</p>
                    <p class="text-sm text-gray-500">Total Apps</p>
                </div>
            </div>
            <div class="bg-white shadow p-4 rounded-xl flex items-center gap-4">
                <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center text-3xl">✅</div>
                <div>
                    <p class="text-3xl font-bold text-emerald-600">{{ $installed }}</p>
                    <p class="text-sm text-gray-500">Installed</p>
                </div>
            </div>
            <div class="bg-white shadow p-4 rounded-xl flex items-center gap-4">
                <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center text-3xl">✨</div>
                <div>
                    <p class="text-3xl font-bold text-amber-600">{{ $newApps }}</p>
                    <p class="text-sm text-gray-500">New Apps</p>
                </div>
            </div>

            <!-- Quick Action -->
            @if ($totalApps === $installed)
                <div class="bg-gradient-to-r from-red-500 to-teal-500 text-white p-4 rounded-xl flex items-center justify-center">
                    <button onclick="installAllNew(this)" 
                            class="w-full h-full py-3 font-semibold"
                            data-url="{{ route('apps.manage.addAll', 0) }}"
                            data-status="0">
                        🗑️ Quick Uninstall All Apps
                    </button>
                </div>
            @else
                <div class="bg-gradient-to-r from-violet-500 to-teal-500 text-white p-4 rounded-xl flex items-center justify-center">
                    <button onclick="installAllNew(this)" 
                            class="w-full h-full py-3 font-semibold"
                            data-url="{{ route('apps.manage.addAll', 1) }}"
                            data-status="1">
                        🚀 Quick Install All New
                    </button>
                </div>
            @endif
        </div>

        <!-- Book 2 Live Panel -->
        <div id="book2LivePanel" class="hidden bg-white border border-emerald-300 rounded-3xl p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-bold text-xl flex items-center gap-2">
                    📖 {{ $latestBook['data']['title'] ?? ''}} • Live • Expense Ledger • {{ date('d M Y • h:i A'); }}
                    <span class="text-emerald-500 text-xs bg-emerald-100 px-3 py-1 rounded-full">✅ Synced</span>
                </h3>
                <button onclick="closeBook2Live()" class="text-gray-400 hover:text-gray-600 text-xl">✕</button>
            </div>
            
            <div class="grid grid-cols-12">
                <!-- Mini Table -->
                <div class="col-span-12">
                    <div class="rander-transactions"></div>
                    <div class="flex justify-end gap-3 mt-4">
                        <button  class="text-xs underline text-gray-500">📥 Export CSV</button>
                        <button onclick="closeBook2Live()" class="px-5 py-2 bg-emerald-600 text-white rounded-2xl">Done ✓ Back to Dashboard</button>
                    </div>
                </div>
            </div>
            
            <div class="text-center text-xs text-emerald-600 mt-4">
                ✅ All changes saved in real-time • Fully interactive
            </div>
        </div>

        <div class="text-xs text-gray-400 mt-8 text-center suggestion-custom">
            Click the green button above to {{ $latestBook['data']['title'] ?? ''}} • Live • Expense Ledger
        </div>
    </div>
    <script>
        var categoryRoute = "{{ route('apps.ledger.entries.requests') }}";
        var categoryToken = "{{ csrf_token() }}";
        var bookId = "{{ $latestBook['data']['_id'] ?? '' }}";
    
        function installAllNew(btn) {
            const $btn = $(btn);
            const url = $btn.data('url');
            const status = $btn.data('status');

            if (!url) {
                toastr.error("Invalid request!");
                return;
            }

            $btn.prop('disabled', true);
            const originalHtml = $btn.html();
            $btn.html('<i class="fa fa-spinner fa-spin"></i> Processing...');

            const isUninstall = status == 0;

            $.post(url)
                .done(function (res) {
                    toastr.success(res.message || (isUninstall ? '✅ All apps uninstalled!' : '✅ All apps installed!'));
                    setTimeout(() => location.reload(), 2000);
                })
                .fail(function () {
                    toastr.error("Server error!");
                })
                .always(function () {
                    $btn.prop('disabled', false).html(originalHtml);
                });
        }

        function openBook2Live() {
            $('#book2LivePanel').removeClass('hidden').slideDown(300);
            $('.suggestion-custom').hide();
        }

        function closeBook2Live() {
            $('#book2LivePanel').slideUp(300);
            $('.suggestion-custom').show();
        }

        function addLiveTransaction() {
            const amount = $('#amt').val() || 0;
            const type = $('#typeSelect').val() === 'income' ? 'Income' : 'Expense';
            const color = $('#typeSelect').val() === 'income' ? 'text-emerald-500' : 'text-rose-500';
            const sign = $('#typeSelect').val() === 'income' ? '+ ₹' : '- ₹';

            const row = `
                <tr class="border-t">
                    <td class="p-3">20/03/2026</td>
                    <td class="p-3 ${color} font-medium">${type}</td>
                    <td class="p-3 font-medium ${color}">${sign}${amount}</td>
                    <td class="p-3">🍔 Food / 🚌 Travel</td>
                    <td class="p-3"><button onclick="removeRow(this)" class="text-red-500">🗑</button></td>
                </tr>`;

            $('#liveTable').prepend(row);
            toastr.success(`💰 ₹${amount} saved successfully in {{ $latestBook['data']['title'] ?? ''}}`);
        }

        function removeRow(el) {
            $(el).closest('tr').fadeOut(300, function() { $(this).remove(); });
            toastr.warning('Record removed');
        }

        $(document).ready(function() {
            // // Auto open demo
            setTimeout(() => {
                // openBook2Live();
            }, 800);

            // Ctrl + B shortcut
            $(document).keydown(function(e) {
                if (e.ctrlKey && e.key === "b") {
                    e.preventDefault();
                    openBook2Live();
                }
            });
        });
    </script>
    <script src="{{ asset('assets/js/manage-app-ledger-entries.js') }}"></script>

@endsection