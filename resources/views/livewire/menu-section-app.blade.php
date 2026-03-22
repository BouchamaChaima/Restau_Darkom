<div class="container-fluid mx-auto my-5 row" id="res_menu">
    <select wire:model="selectedCategory" id="selectedCategory" class="form-control w-100 col-md-4">
        <option value="">All Categories</option>
        @foreach ($categories as $category)
            <option value="{{$category->category}}">{{$category->category}}</option>
        @endforeach
    </select>
    <div class="col-md-12 mt-4 row">
        {{ $repas->links() }}
        @foreach ($repas as $repa)
            <div class="col-md-4 mt-3">
                <img class="menu-conetnt-img" src="{{asset('imgs/'.$repa->photo)}}" alt="{{$repa->nom}}">
                <div class="menu-conetnt-text">
                    <h5 class="menu-name">{{$repa->nom}}</h5>
                    <p class="menu-price">{{$repa->price}} DH</p>
                </div>
            </div>
        @endforeach
        {{ $repas->links() }}
    </div>
</div>
