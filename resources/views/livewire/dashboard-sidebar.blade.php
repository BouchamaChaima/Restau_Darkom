<div class="side_menu col-md-2">
    <ul>
        <li wire:click="$emit('menuSelected', 'dashboard')">Dashboard</li>
        <li wire:click="$emit('menuSelected', 'reservations')">Reservations</li>
        <li wire:click="$emit('menuSelected', 'tables')" >Tables</li>
        <li wire:click="$emit('menuSelected', 'clients')" >Clients</li>
        <li wire:click="$emit('menuSelected', 'repas')" >Dishes</li>
    </ul>
</div>
