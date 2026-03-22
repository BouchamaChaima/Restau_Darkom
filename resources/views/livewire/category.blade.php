<div class="container-fluid" id="menu">
    <div class="container">
        <ul class="row menu-items mt-3 justify-content-between">
            <li class="col-md-2 col-4 menu-item {{ $selectedCategory === 'main course' ? 'selected' : '' }}" wire:click="$set('selectedCategory', 'main course')"><span>Main course</span></li>
            <li class="col-md-2 col-4 menu-item {{ $selectedCategory === 'Appetizer' ? 'selected' : '' }}" wire:click="$set('selectedCategory', 'Appetizer')"><span>Appetizers</span></li>
            <li class="col-md-2 col-4 menu-item {{ $selectedCategory === 'cold beverages' ? 'selected' : '' }}" wire:click="$set('selectedCategory', 'cold beverages')"><span>Cold beverages</span></li>
            <li class="col-md-2 col-4 menu-item {{ $selectedCategory === 'hot beverages' ? 'selected' : '' }}" wire:click="$set('selectedCategory', 'hot beverages')"><span>Hot beverages</span></li>
            <li class="col-md-2 col-4 menu-item {{ $selectedCategory === 'Dessert' ? 'selected' : '' }}" wire:click="$set('selectedCategory', 'Dessert')"><span>Dessert</span></li>
            <li class="col-md-2 col-4 menu-item {{ $selectedCategory === 'soups' ? 'selected' : '' }}" wire:click="$set('selectedCategory', 'soups')"><span>Soups</span></li>
        </ul>

        <div class="menu">
            @foreach ($repas as $repa)
            <div class="col-md-4 mt-3 menu-conetnt">
                <img class="menu-conetnt-img" src="{{asset('./imgs/'.$repa->photo)}}" alt="{{$repa->nom}}">
                <div class="menu-conetnt-text">
                    <h5 class="menu-name">{{$repa->nom}}</h5>
                    <p class="menu-price">{{$repa->price}} DH</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
