const STORAGE_KEY = 'ebike_data';

const defaultData = {
  orders: [
    {
      id: 'MT-0892',
      bikeId: 'EBK-2023-8942',
      client: 'Carlos Mendoza',
      model: 'Trek Marlin 7',
      entryDate: '2023-10-24T10:00:00',
      status: 'en_proceso',
      serviceType: 'Preventivo Completo',
      diagnosis: 'Ruido en tren delantero, posible holgura en direccion.',
      parts: [
        { sku: 'BRK-002', name: 'Pastillas de Freno (Par)', price: 25.00, selected: true },
        { sku: 'CBL-014', name: 'Cable de Cambios', price: 12.50, selected: true }
      ],
      laborHours: 1.5,
      notes: ''
    },
    {
      id: 'MT-0891',
      bikeId: 'EBK-2023-8941',
      client: 'Ana López',
      model: 'Specialized Rockhopper',
      entryDate: '2023-10-23T14:30:00',
      status: 'pendiente',
      serviceType: 'Cambio Frenos',
      diagnosis: 'Pastillas desgastadas al 80%.',
      parts: [
        { sku: 'BRK-002', name: 'Pastillas de Freno (Par)', price: 25.00, selected: true }
      ],
      laborHours: 1.0,
      notes: ''
    },
    {
      id: 'MT-0890',
      bikeId: 'EBK-2023-8940',
      client: 'Javier Ruiz',
      model: 'Giant Talon 3',
      entryDate: '2023-10-22T09:00:00',
      status: 'listo',
      serviceType: 'Lubricación Cadena',
      diagnosis: 'Cadena oxidada por humedad.',
      parts: [],
      laborHours: 0.5,
      notes: 'Entregado al cliente.'
    },
    {
      id: 'MT-0889',
      bikeId: 'EBK-2023-8939',
      client: 'María González',
      model: 'Commuter X1',
      entryDate: '2023-10-24T08:15:00',
      status: 'critico',
      serviceType: 'Overhaul Completo',
      diagnosis: 'Falla de motor: ausencia de asistencia en rueda trasera.',
      parts: [
        { sku: 'MOT-001', name: 'Motor Hub Trasero 500W', price: 220.00, selected: false },
        { sku: 'BAT-045', name: 'Batería 48V 15Ah', price: 350.00, selected: false }
      ],
      laborHours: 4.0,
      notes: 'Esperando aprobación de presupuesto.'
    },
    {
      id: 'MT-0888',
      bikeId: 'EBK-2023-8938',
      client: 'Luis Fernández',
      model: 'Touring Plus',
      entryDate: '2023-10-21T11:45:00',
      status: 'en_proceso',
      serviceType: 'Revisión Sistema Eléctrico',
      diagnosis: 'Display parpadea, posible fallo en controlador.',
      parts: [
        { sku: 'DSP-012', name: 'Display LCD TFT', price: 60.00, selected: true }
      ],
      laborHours: 2.0,
      notes: ''
    }
  ],
  inventory: [
    {
      id: 'INV-001',
      sku: 'BRK-002',
      name: 'Pastillas de Freno (Par)',
      category: 'Frenado',
      stock: 18,
      minStock: 5,
      price: 25.00,
      image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuDhKJM8JDZlJQ5v4wNGD1aElrQzE1ZX28cXd9jL6XIPXeBXZifrlOt4nXIQmvuolazEjUO8PIsZKsduBjDR-XZZimi4fAzdI0wudwF1jizE_rEzauAjYw78mLEXxixy0zT4j46nzIxcdsHyGqNx-DfOSz8lPxtIhHe13u5rSTOtw-PbcvT8O770uUSrwDo1Z1r6PNIM8rXdeoQTIhRJ04CE64hAn5Pcgqfy5pemcbu15gObfX85aOP5'
    },
    {
      id: 'INV-002',
      sku: 'CBL-014',
      name: 'Cable de Cambios',
      category: 'Transmisión',
      stock: 2,
      minStock: 10,
      price: 12.50,
      image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuAEsnNE9XmT0frJ8cvOiqTnhVVn74s3Tz-hWD3DUd-eQR1oHLsxGy0u3ACwqZb3jifO43MqS5bnS0zsgfhxb6rY_KAXrUxOPU29TU1A8gsAe9-I9R1KlHaUVFJW5qNnxqjM99C8hRXaJ1uJwpyGnOc5y1gc9YDV96rBi7059m4EW4M1JEboMuUdY7ns4W_LmEu_AfzgQit1_yAi1hSO6b2JdzeC2GSCqpTka9r73qnVWRGNwDOettSA'
    },
    {
      id: 'INV-003',
      sku: 'MOT-001',
      name: 'Motor Hub Trasero 500W',
      category: 'Tracción',
      stock: 0,
      minStock: 2,
      price: 220.00,
      image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuD_5sMK1Z1ZbanLQdEVhoNekWUBviy1XxN2H7MpJqh_qqFvo6hqEPJsE_p5cMcqnZ7622UvzG7MZSjckvggzJaNIQxe64taJ2FsfWnWMCm6dker3V5KBJpMuxBkm2GROcyQ1U1LcCz4gMqJ-ogXEkfnzri8vLVou_58W1wd0MbEt_AxXoLPpFLtpdAzjJBD8xdOEORY1ISFiebF9c2nMSTUSzDoJLMnDzhvy2S6BYh1RMrc7n_ZJOFF'
    },
    {
      id: 'INV-004',
      sku: 'BAT-045',
      name: 'Batería 48V 15Ah Pro',
      category: 'Energía',
      stock: 4,
      minStock: 3,
      price: 350.00,
      image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuAEsnNE9XmT0frJ8cvOiqTnhVVn74s3Tz-hWD3DUd-eQR1oHLsxGy0u3ACwqZb3jifO43MqS5bnS0zsgfhxb6rY_KAXrUxOPU29TU1A8gsAe9-I9R1KlHaUVFJW5qNnxqjM99C8hRXaJ1uJwpyGnOc5y1gc9YDV96rBi7059m4EW4M1JEboMuUdY7ns4W_LmEu_AfzgQit1_yAi1hSO6b2JdzeC2GSCqpTka9r73qnVWRGNwDOettSA'
    },
    {
      id: 'INV-005',
      sku: 'DSP-012',
      name: 'Display LCD Multifunción TFT',
      category: 'Electrónica',
      stock: 12,
      minStock: 4,
      price: 60.00,
      image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuDYhM_5qNIoepOiVx18i8OpkkwUcdnD2kxLCMYmwlnuiGoMRc5yY38GQCYylrT8_wWrs_PhQ_9GPlhUmIUxcGxoZlZ4HK1cf9lauSyCl6yxyeJPZAGZKs0YCJdeE8hSfBxakt0J0S-EogHQh70E_8pYhggPDUEkbU8Om970o1u2prh2i39wG5QNWx9W86j2NZyyTRipRGGauyhvpUkjJ_q5nOpVpomy0YjJry9zjj3M8133qLBwlV4X'
    },
    {
      id: 'INV-006',
      sku: 'FRN-009',
      name: 'Juego Frenos Hidráulicos',
      category: 'Frenado',
      stock: 0,
      minStock: 3,
      price: 85.00,
      image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuDhKJM8JDZlJQ5v4wNGD1aElrQzE1ZX28cXd9jL6XIPXeBXZifrlOt4nXIQmvuolazEjUO8PIsZKsduBjDR-XZZimi4fAzdI0wudwF1jizE_rEzauAjYw78mLEXxixy0zT4j46nzIxcdsHyGqNx-DfOSz8lPxtIhHe13u5rSTOtw-PbcvT8O770uUSrwDo1Z1r6PNIM8rXdeoQTIhRJ04CE64hAn5Pcgqfy5pemcbu15gObfX85aOP5'
    }
  ],
  auditLog: [
    {
      id: 'AUD-001',
      orderId: 'MT-0892',
      timestamp: '2023-10-24T14:30:00',
      user: 'Carlos Mendoza',
      fromStatus: 'en_proceso',
      toStatus: 'listo',
      notes: 'Se completó el ajuste de frenos regenerativos y balanceo de batería. Unidad lista para entrega.'
    },
    {
      id: 'AUD-002',
      orderId: 'MT-0892',
      timestamp: '2023-10-23T09:15:00',
      user: 'Ana Pérez',
      fromStatus: 'esperando_piezas',
      toStatus: 'en_proceso',
      notes: 'Se recibieron las pastillas de freno. Iniciando montaje en banco de trabajo 3.'
    },
    {
      id: 'AUD-003',
      orderId: 'MT-0892',
      timestamp: '2023-10-21T16:45:00',
      user: 'Ana Pérez',
      fromStatus: 'revision_inicial',
      toStatus: 'esperando_piezas',
      notes: 'Desgaste severo en frenos detectado. Se solicita repuesto al almacén central.'
    },
    {
      id: 'AUD-004',
      orderId: 'MT-0892',
      timestamp: '2023-10-21T10:00:00',
      user: 'Recepción Taller',
      fromStatus: 'sin_estado',
      toStatus: 'revision_inicial',
      notes: 'Ingreso del vehículo al taller. Cliente reporta ruido extraño al frenar.'
    }
  ]
};

function loadData() {
  const raw = localStorage.getItem(STORAGE_KEY);
  if (raw) {
    try {
      return JSON.parse(raw);
    } catch (e) {
      return JSON.parse(JSON.stringify(defaultData));
    }
  }
  return JSON.parse(JSON.stringify(defaultData));
}

function saveData(data) {
  localStorage.setItem(STORAGE_KEY, JSON.stringify(data));
}

let appData = loadData();

function getData() {
  return appData;
}

function persist() {
  saveData(appData);
}

function resetData() {
  appData = JSON.parse(JSON.stringify(defaultData));
  persist();
}

function addAuditEntry(orderId, fromStatus, toStatus, notes, user) {
  const entry = {
    id: 'AUD-' + String(Date.now()).slice(-6),
    orderId,
    timestamp: new Date().toISOString(),
    user: user || 'Sistema',
    fromStatus: fromStatus || 'sin_estado',
    toStatus: toStatus || 'sin_estado',
    notes: notes || ''
  };
  if (!Array.isArray(appData.auditLog)) {
    appData.auditLog = [];
  }
  appData.auditLog.unshift(entry);
  persist();
  return entry;
}

function updateOrderStatus(orderId, newStatus, notes, user) {
  const order = (appData.orders || []).find(o => o.id === orderId);
  if (order) {
    const oldStatus = order.status;
    order.status = newStatus;
    if (notes) order.notes = notes;
    persist();
    return addAuditEntry(orderId, oldStatus, newStatus, notes, user);
  }
  return null;
}

function getOrderById(id) {
  return (appData.orders || []).find(o => o.id === id);
}

function getInventoryBySku(sku) {
  return (appData.inventory || []).find(i => i.sku === sku);
}

function updateInventoryStock(sku, delta) {
  const item = (appData.inventory || []).find(i => i.sku === sku);
  if (item) {
    item.stock = Math.max(0, item.stock + delta);
    persist();
  }
  return item;
}

function addOrder(order) {
  if (!Array.isArray(appData.orders)) {
    appData.orders = [];
  }
  appData.orders.unshift(order);
  persist();
  return order;
}

// Carga centralizada y sincronizada de órdenes desde la base de datos MySQL
function fetchBackendOrders(callback) {
  const isInsideViews = window.location.pathname.includes('/views/');
  const endpoint = isInsideViews 
    ? '../../controllers/obtener_mantenimientos.php' 
    : '../controllers/obtener_mantenimientos.php';

  fetch(endpoint)
    .then(res => {
      if (!res.ok) throw new Error('HTTP ' + res.status);
      return res.json();
    })
    .then(datosBD => {
      if (Array.isArray(datosBD) && datosBD.length > 0) {
        const ordenesReales = datosBD.map(fila => {
          let st = String(fila.estado || 'pendiente').toLowerCase();
          if (st === 'crítico') st = 'critico';
          if (st === 'completado') st = 'listo';

          return {
            id_manten: fila.id_manten,
            id: `BK-${fila.id_manten}`,
            bikeId: `EBK-${fila.id_bicicleta || fila.id_manten}`,
            client: fila.cliente || 'Cliente General',
            model: fila.modelo || 'EcoBike',
            entryDate: fila.fecha_ingreso || new Date().toISOString(),
            status: st,
            serviceType: fila.tipo_manten || 'Mantenimiento General',
            diagnosis: fila.diagnostico || '',
            cost: fila.costo || '0.00',
            parts: [],
            laborHours: 0,
            notes: ''
          };
        });

        appData.orders = ordenesReales;
      }
      if (typeof callback === 'function') {
        callback(appData.orders);
      }
    })
    .catch(err => {
      console.warn("Aviso: No se pudo conectar con el endpoint de mantenimientos (usando almacenamiento local):", err);
      if (typeof callback === 'function') {
        callback(appData.orders);
      }
    });
}

// Carga centralizada y sincronizada de repuestos desde la base de datos MySQL
function fetchBackendInventory(callback) {
  const isInsideViews = window.location.pathname.includes('/views/');
  const endpoint = isInsideViews 
    ? '../../controllers/obtener_inventario.php' 
    : '../controllers/obtener_inventario.php';

  fetch(endpoint)
    .then(res => {
      if (!res.ok) throw new Error('HTTP ' + res.status);
      return res.json();
    })
    .then(datosBD => {
      if (Array.isArray(datosBD) && datosBD.length > 0) {
        const defaultImages = {
          'Frenado': 'https://lh3.googleusercontent.com/aida-public/AB6AXuDhKJM8JDZlJQ5v4wNGD1aElrQzE1ZX28cXd9jL6XIPXeBXZifrlOt4nXIQmvuolazEjUO8PIsZKsduBjDR-XZZimi4fAzdI0wudwF1jizE_rEzauAjYw78mLEXxixy0zT4j46nzIxcdsHyGqNx-DfOSz8lPxtIhHe13u5rSTOtw-PbcvT8O770uUSrwDo1Z1r6PNIM8rXdeoQTIhRJ04CE64hAn5Pcgqfy5pemcbu15gObfX85aOP5',
          'Transmisión': 'https://lh3.googleusercontent.com/aida-public/AB6AXuAEsnNE9XmT0frJ8cvOiqTnhVVn74s3Tz-hWD3DUd-eQR1oHLsxGy0u3ACwqZb3jifO43MqS5bnS0zsgfhxb6rY_KAXrUxOPU29TU1A8gsAe9-I9R1KlHaUVFJW5qNnxqjM99C8hRXaJ1uJwpyGnOc5y1gc9YDV96rBi7059m4EW4M1JEboMuUdY7ns4W_LmEu_AfzgQit1_yAi1hSO6b2JdzeC2GSCqpTka9r73qnVWRGNwDOettSA',
          'Tracción': 'https://lh3.googleusercontent.com/aida-public/AB6AXuD_5sMK1Z1ZbanLQdEVhoNekWUBviy1XxN2H7MpJqh_qqFvo6hqEPJsE_p5cMcqnZ7622UvzG7MZSjckvggzJaNIQxe64taJ2FsfWnWMCm6dker3V5KBJpMuxBkm2GROcyQ1U1LcCz4gMqJ-ogXEkfnzri8vLVou_58W1wd0MbEt_AxXoLPpFLtpdAzjJBD8xdOEORY1ISFiebF9c2nMSTUSzDoJLMnDzhvy2S6BYh1RMrc7n_ZJOFF',
          'Energía': 'https://lh3.googleusercontent.com/aida-public/AB6AXuAEsnNE9XmT0frJ8cvOiqTnhVVn74s3Tz-hWD3DUd-eQR1oHLsxGy0u3ACwqZb3jifO43MqS5bnS0zsgfhxb6rY_KAXrUxOPU29TU1A8gsAe9-I9R1KlHaUVFJW5qNnxqjM99C8hRXaJ1uJwpyGnOc5y1gc9YDV96rBi7059m4EW4M1JEboMuUdY7ns4W_LmEu_AfzgQit1_yAi1hSO6b2JdzeC2GSCqpTka9r73qnVWRGNwDOettSA',
          'Electrónica': 'https://lh3.googleusercontent.com/aida-public/AB6AXuDYhM_5qNIoepOiVx18i8OpkkwUcdnD2kxLCMYmwlnuiGoMRc5yY38GQCYylrT8_wWrs_PhQ_9GPlhUmIUxcGxoZlZ4HK1cf9lauSyCl6yxyeJPZAGZKs0YCJdeE8hSfBxakt0J0S-EogHQh70E_8pYhggPDUEkbU8Om970o1u2prh2i39wG5QNWx9W86j2NZyyTRipRGGauyhvpUkjJ_q5nOpVpomy0YjJry9zjj3M8133qLBwlV4X',
          'Ruedas': 'https://lh3.googleusercontent.com/aida-public/AB6AXuDhKJM8JDZlJQ5v4wNGD1aElrQzE1ZX28cXd9jL6XIPXeBXZifrlOt4nXIQmvuolazEjUO8PIsZKsduBjDR-XZZimi4fAzdI0wudwF1jizE_rEzauAjYw78mLEXxixy0zT4j46nzIxcdsHyGqNx-DfOSz8lPxtIhHe13u5rSTOtw-PbcvT8O770uUSrwDo1Z1r6PNIM8rXdeoQTIhRJ04CE64hAn5Pcgqfy5pemcbu15gObfX85aOP5'
        };

        const inventarioReal = datosBD.map(fila => {
          const cat = fila.categoria || fila.proveedor || 'General';
          return {
            id: 'INV-' + fila.id_repuesto,
            id_repuesto: fila.id_repuesto,
            sku: fila.sku || ('REP-00' + fila.id_repuesto),
            name: fila.nombre_rep,
            category: cat,
            stock: Number(fila.cantidad_disponible || 0),
            minStock: Number(fila.stock_minimo || 5),
            price: Number(fila.precio_actual || 0),
            partCost: Number(fila.costo_repuestos || 0),
            supplier: fila.proveedor || '',
            laborCost: Number(fila.costo_mano_obra || 0),
            image: fila.imagen || defaultImages[cat] || defaultImages['Frenado']
          };
        });

        appData.inventory = inventarioReal;
      }
      if (typeof callback === 'function') {
        callback(appData.inventory);
      }
    })
    .catch(err => {
      console.warn("Aviso: No se pudo conectar con el endpoint de inventario (usando almacenamiento local):", err);
      if (typeof callback === 'function') {
        callback(appData.inventory);
      }
    });
}
