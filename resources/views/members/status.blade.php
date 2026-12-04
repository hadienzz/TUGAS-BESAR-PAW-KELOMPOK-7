<span @class(['badge', 'positive' => $member->membership_status === 'Aktif', 'ended' => $member->membership_status === 'Berakhir'])>{{ $member->membership_status }}</span>
