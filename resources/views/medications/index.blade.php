@extends('layout.index')
@section('title', 'Medicamentos')

@section('content')
    <div id="app">

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="mb-0">Gestión de Medicamentos</h3>
                    <small class="text-muted">
                        Administración de inventario farmacéutico
                    </small>
                </div>

                <button class="btn btn-primary" @click="openModalCreate()">
                    + Nuevo medicamento
                </button>
            </div>

            <div class="card-body">
                @include('medications.Sections.medicationsTable')
            </div>
        </div>

        @include('medications.Modals.createModal')
    </div>
    <script>
        const app = Vue.createApp({
            data() {
                return {
                    medicationList: [],
                    formForCreate: {
                        nameMedicament: '',
                        laboratory: '',
                        stock: null,
                        price: null,
                        description: ''
                    }
                }
            },
            methods: {
                validateFormForCreate() {
                    if (
                        !this.formForCreate.nameMedicament ||
                        !this.formForCreate.laboratory ||
                        !this.formForCreate.stock ||
                        !this.formForCreate.price ||
                        !this.formForCreate.description
                    ) {
                        return false;
                    }
                    return true;

                },

                createMedication() {
                    if (!this.validateFormForCreate()) {
                        alert('Debe llenar todos los campos')
                        return;
                    }

                    fetch('{{ route('Medications.Get.CreateMedications') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        },
                        body: JSON.stringify(this.formForCreate)
                    })
                        .then((res) => res.json())
                        .then((response) => {

                        })
                        .catch((err) => {
                            alert('Se produjo un error')
                        })
                },

                openModalCreate() {
                    $('#createMedicationModal').modal('show');
                },

                updateMedication(item) {
                    console.log('Actualizar', item);
                },

                deleteMedication(id) {
                    if (!confirm('¿Desea eliminar este medicamento?')) return;

                    console.log('Eliminar', id);
                },

                getMedications() {
                    fetch('{{ route('Medications.Get.GetMedications') }}', {
                        method: 'GET',
                        headers: {
                            'Content-Type': 'application/json',
                            'accept': 'application/json',
                        }
                    })
                        .then((res) => res.json())
                        .then((response) => {
                            this.medicationList = response.medicationList;
                        })
                        .catch((err) => {
                            console.log(err)
                            alert('Se produjo un error')
                        })
                }
            },
            mounted() {
                this.getMedications();
            }
        });

        app.mount('#app');
    </script>
@endsection