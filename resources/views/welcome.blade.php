@extends('layout.index')
@section('title', 'Medicamentos')

@section('content')
    <div id="app">
        <div class="container-fluid">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center py-5">

                    <h1 class="display-5 fw-bold mb-3">
                        ¡Bienvenido a Pharmacy!
                    </h1>

                    <p class="lead text-muted mb-4">
                        Administra medicamentos, inventario, ventas y clientes de manera
                        rápida y organizada desde un solo lugar.
                    </p>

                    <hr class="my-4">

                    <div class="row text-center mt-4">
                        <div class="col-md-3 mb-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5>Medicamentos</h5>
                                    <p class="text-muted mb-0">
                                        Consulta y administra el catálogo de medicamentos.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 mb-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5>Inventario</h5>
                                    <p class="text-muted mb-0">
                                        Controla existencias y movimientos de productos.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 mb-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5>Ventas</h5>
                                    <p class="text-muted mb-0">
                                        Registra y consulta las ventas realizadas.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 mb-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5>Clientes</h5>
                                    <p class="text-muted mb-0">
                                        Gestiona la información de tus clientes.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection