<div class="table-wrap">
    <table>
        <thead><tr>
            <th scope="col">Transaksi</th>
            @if ($showMember)<th scope="col">Member</th>@endif
            <th scope="col">Paket</th><th scope="col">Periode aktif</th><th scope="col">Metode</th><th scope="col" class="numeric">Nominal</th>
        </tr></thead>
        <tbody>
        @forelse ($payments as $payment)
            <tr>
                <td><a href="{{ route('payments.show', $payment) }}">{{ $payment->reference }}</a><small>{{ $payment->paid_on->translatedFormat('j M Y') }}</small></td>
                @if ($showMember)<td><a href="{{ route('members.show', $payment->member) }}">{{ $payment->member->name }}</a></td>@endif
                <td>{{ $payment->package_name }}</td>
                <td>{{ $payment->starts_on->translatedFormat('j M Y') }} – {{ $payment->ends_on->translatedFormat('j M Y') }}</td>
                <td>{{ \App\Models\Payment::METHODS[$payment->method] }}</td>
                <td class="numeric">Rp{{ number_format($payment->amount, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="{{ $showMember ? 6 : 5 }}" class="empty">{{ $showMember ? 'Tidak ada pembayaran pada periode ini.' : 'Belum ada pembayaran untuk member ini.' }}</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
