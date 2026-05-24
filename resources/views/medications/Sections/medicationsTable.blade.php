<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Nombre</th>
                <th>Laboratorio</th>
                <th>Stock</th>
                <th>Precio</th>
                <th class="text-center">Acciones</th>
            </tr>
        </thead>

        <tbody>
            <tr v-for="item in medicationList" :key="item.id">

                <td>@{{ item.id }}</td>

                <td><strong>@{{ item.name }}</strong></td>

                <td>@{{ item.laboratory }}</td>

                <td>
                    <span class="badge" :class="item.stock > 50 ? 'bg-success' : 'bg-warning text-dark'">
                        @{{ item.stock }}
                    </span>
                </td>

                <td>$ @{{ Number(item.price).toLocaleString() }}</td>

                <td class="text-center">
                    <button class="btn btn-sm btn-outline-primary me-2" @click="openModalForUpdate(item)">
                        Actualizar
                    </button>

                    <button class="btn btn-sm btn-outline-danger" @click="deleteMedication(item.id)">
                        Eliminar
                    </button>
                </td>
            </tr>

            <tr v-if="!medicationList.length">
                <td colspan="6" class="text-center text-muted py-4">
                    No hay medicamentos registrados
                </td>
            </tr>

        </tbody>
    </table>
</div>