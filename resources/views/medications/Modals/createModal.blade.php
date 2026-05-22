<div class="modal fade" id="createMedicationModal" tabindex="-1" aria-labelledby="createMedicationModalLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">

            <div class="modal-header">
                <h4 class="modal-title" id="createMedicationModalLabel">
                    Crear medicamento
                </h4>

                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar">
                </button>
            </div>

            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            Nombre
                        </label>

                        <input type="text" class="form-control" placeholder="Ej: Acetaminofén" v-model="formForCreate.nameMedicament">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            Laboratorio
                        </label>

                        <input type="text" class="form-control" placeholder="Ej: Genfar" v-model="formForCreate.laboratory">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            Stock
                        </label>

                        <input type="number" min="0" class="form-control" placeholder="Cantidad disponible"
                            v-model="formForCreate.stock">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            Precio
                        </label>

                        <input type="number" min="0" step="0.01" class="form-control"
                            placeholder="Precio del medicamento" v-model="formForCreate.price">
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label fw-bold">
                            Descripción
                        </label>

                        <textarea rows="4" class="form-control" placeholder="Descripción del medicamento"
                            v-model="formForCreate.description">
                        </textarea>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    Cancelar
                </button>

                <button type="button" class="btn btn-primary" @click="createMedication">
                    Guardar medicamento
                </button>

            </div>

        </div>
    </div>

</div>