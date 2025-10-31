import { Dexie } from 'dexie';

const db = new Dexie("Stok");

db.version(1).stores({
    masuk: `
        id,
        barcode,
        name,
        timestamp
        `,
    keluar: `
        id,
        barcode,
        name,
        timestamp
        `,
});

window.db = db;
export default db;
