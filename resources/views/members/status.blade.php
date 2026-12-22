<span @class([
    'badge',
    'positive' => $member->membership_status === 'Aktif',
    'soon' => $member->membership_status === 'Segera Berakhir',
    'ended' => $member->membership_status === 'Berakhir',
])>{{ $member->membership_status }}</span>
