<?php

?>
<div class="dashboard-content">
    @if ($activeMenu === 'reservations')
    <livewire:reservation-dashboard />
    @elseif ($activeMenu === 'tables')
    <livewire:table-dashboard />
    @elseif ($activeMenu === 'clients')
    <livewire:client-dashboard />
    @elseif ($activeMenu === 'repas')
    <livewire:repa-dashboard />
    @else
    <livewire:main-dashboard />
    @endif
</div>
