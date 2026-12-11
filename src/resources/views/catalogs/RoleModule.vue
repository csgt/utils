<template>
    <div class="card mb-1" :class="color">
        <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
            <span>{{ module.description }}</span>
            <div class="d-flex gap-1">
                <button type="button" class="btn btn-sm" aria-label="Quitar todos los permisos" @click="set(false)">
                    <i class="fa-regular fa-square text-danger" aria-hidden="true"></i>
                </button>
                <button type="button" class="btn btn-sm" aria-label="Seleccionar todos los permisos" @click="set(true)">
                    <i class="fa-regular fa-square-check text-success" aria-hidden="true"></i>
                </button>
                <button
                    type="button"
                    class="btn btn-sm"
                    aria-label="Mostrar u ocultar permisos"
                    aria-expanded="false"
                    :aria-controls="'collapse_body' + module.name"
                    data-bs-toggle="collapse"
                    :data-bs-target="'#collapse_body' + module.name"
                >
                    <i class="fas fa-minus" aria-hidden="true"></i>
                </button>
            </div>
        </div>
        <div class="card-body collapse" :id="'collapse_body' + module.name">
            <div class="form-check" v-for="mp in module.modulepermissions" :key="mp.name">
                <input :id="mp.name" class="form-check-input" type="checkbox" v-model="mp.enabled" />
                <label :for="mp.name" class="form-check-label">{{ mp.description }}</label>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    props: {
        module: null,
    },
    methods: {
        set(bool) {
            this.module.modulepermissions.forEach((mp) => {
                mp.enabled = bool;
            });
        },
    },
    computed: {
        color() {
            let clase = "card-header";

            if (!this.module) {
                return clase;
            }

            let all = this.module.modulepermissions.reduce((carry, mp) => {
                return carry + 1;
            }, 0);

            let selected = this.module.modulepermissions.reduce((carry, mp) => {
                return carry + (mp.enabled ? 1 : 0);
            }, 0);

            if (all === selected) {
                return `border-success`;
            } else if (selected === 0) {
                return `border-danger`;
            }
            return `border-warning`;
        },
    },
};
</script>
