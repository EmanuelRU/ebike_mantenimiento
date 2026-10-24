// Datos de ejemplo del inventario y mantenimientos v2
const bicicletas = [
    { id: 1, marca: 'Trek', modelo: 'Powerfly', anio: 2023, estado: 'Activa' },
    { id: 2, marca: 'Specialized', modelo: 'Turbo Vado', anio: 2022, estado: 'Activa' },
    { id: 3, marca: 'Giant', modelo: 'Road E+', anio: 2024, estado: 'En reparación' }
];
const mantenimientos = [
    { id: 1, bicicleta_id: 1, tipo: 'Revisión de batería', fecha: '2026-10-25', estado: 'Completado' },
    { id: 2, bicicleta_id: 3, tipo: 'Cambio de frenos', fecha: '2026-10-30', estado: 'Pendiente' }
];
export { bicicletas, mantenimientos };