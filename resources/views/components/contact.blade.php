<div class="contact-reservation" id="contact">
    @if (session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif
        <div class="contact-reservation-cov">
            <div class="contact">
                <h3 class="text-light text-center mt-3">Contact us</h3>
                <h2 class="text-light text-start my-5 fw-bold fs-2 w-75">
                    Here You Can Make A Reservation Or Just Come to our Restaurant
                </h2>
                <div class="contact-infos mt-4">
                    <div class="">
                        <h5 class="text-start">Phone Numbers</h5>
                        <p class="text-start">+212 645 658 421 <br> +212 523 487 162</p>
                        <div class="icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-telephone-fill" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M1.885.511a1.745 1.745 0 0 1 2.61.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="">
                        <h5 class="text-start">Email Adresses</h5>
                        <p class="text-start">restau-darkom@gmail.com <br> bouchama.chaima.dev101@gmail.com</p>
                        <div class="icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-envelope-at-fill" viewBox="0 0 16 16">
                                <path d="M2 2A2 2 0 0 0 .05 3.555L8 8.414l7.95-4.859A2 2 0 0 0 14 2H2Zm-2 9.8V4.698l5.803 3.546L0 11.801Zm6.761-2.97-6.57 4.026A2 2 0 0 0 2 14h6.256A4.493 4.493 0 0 1 8 12.5a4.49 4.49 0 0 1 1.606-3.446l-.367-.225L8 9.586l-1.239-.757ZM16 9.671V4.697l-5.803 3.546.338.208A4.482 4.482 0 0 1 12.5 8c1.414 0 2.675.652 3.5 1.671Z"/>
                                <path d="M15.834 12.244c0 1.168-.577 2.025-1.587 2.025-.503 0-1.002-.228-1.12-.648h-.043c-.118.416-.543.643-1.015.643-.77 0-1.259-.542-1.259-1.434v-.529c0-.844.481-1.4 1.26-1.4.585 0 .87.333.953.63h.03v-.568h.905v2.19c0 .272.18.42.411.42.315 0 .639-.415.639-1.39v-.118c0-1.277-.95-2.326-2.484-2.326h-.04c-1.582 0-2.64 1.067-2.64 2.724v.157c0 1.867 1.237 2.654 2.57 2.654h.045c.507 0 .935-.07 1.18-.18v.731c-.219.1-.643.175-1.237.175h-.044C10.438 16 9 14.82 9 12.646v-.214C9 10.36 10.421 9 12.485 9h.035c2.12 0 3.314 1.43 3.314 3.034v.21Zm-4.04.21v.227c0 .586.227.8.581.8.31 0 .564-.17.564-.743v-.367c0-.516-.275-.708-.572-.708-.346 0-.573.245-.573.791Z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
            <div class="reservation">
                <h3 class="text-center">Make a Reservation</h3>
                <form class="row" action="{{ route('reservations.store') }}" method="POST">
                    @csrf
                    <div class="col-md-6 mt-2 form-group">
                        <input class="form-control custom-input" type="text" name="name" placeholder="Your name">
                    </div>
                    <div class="col-md-6 mt-2 form-group">
                        <input class="form-control custom-input" type="email" name="email" placeholder="Email">
                    </div>
                    <div class="col-md-6 mt-2 form-group">
                        <input class="form-control custom-input" type="text" name="phone" placeholder="Phone">
                    </div>
                    <div class="col-md-6 mt-2 form-group">
                        <input class="form-control custom-input" type="text" name="guests" placeholder="Number of guests">
                    </div>
                    <div class="col-md-6 mt-2 form-group">
                        <input class="form-control custom-input" type="date" name="date">
                    </div>
                    <div class="col-md-6 mt-2 form-group">
                        <input class="form-control custom-input" type="text" name="time" placeholder="Time">
                    </div>
                    <div class="form-group mt-2 green-border-focus">
                        <textarea class="form-control custom-input" id="exampleFormControlTextarea5" rows="3" name="message" placeholder="Message"></textarea>
                    </div>
                    <div class="col-md-5 mt-2 form-group">
                        <input class="form-control submit-reserv" type="submit" value="Make a Reservation">
                    </div>
                    @if ($errors->any())
                        <div class="alert alert-danger mt-4">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>
