'use client'

import React from "react";
import {
  Table,
  TableBody,
  TableCell,
  TableHeader,
  TableRow,
} from "../ui/table";

// import { FaEdit, FaTrash } from "react-icons/fa"; // Icon import

// Define the table data with dummy values
interface KeluaranMasukanBarang {
  id: number;
  tanggalJam: string;
  namaBarang: string;
  stokAwal: number;
  stokMasuk: number;
  stokKeluar: number;
  stokAkhir: number;
  aksi: string;
}

// Define the table data using the interface
const tableData: KeluaranMasukanBarang[] = [
  {
    id: 1,
    tanggalJam: "2025-08-08 10:00",
    namaBarang: "Smartphone A",
    stokAwal: 100,
    stokMasuk: 50,
    stokKeluar: 0,
    stokAkhir: 150,
    aksi: "Edit",
  },
  {
    id: 2,
    tanggalJam: "2025-08-08 11:00",
    namaBarang: "Laptop B",
    stokAwal: 50,
    stokMasuk: 0,
    stokKeluar: 10,
    stokAkhir: 40,
    aksi: "Edit",
  },
  {
    id: 3,
    tanggalJam: "2025-08-08 12:00",
    namaBarang: "Mouse C",
    stokAwal: 150,
    stokMasuk: 0,
    stokKeluar: 20,
    stokAkhir: 130,
    aksi: "Edit",
  },
  {
    id: 4,
    tanggalJam: "2025-08-08 13:00",
    namaBarang: "Headphone D",
    stokAwal: 80,
    stokMasuk: 0,
    stokKeluar: 30,
    stokAkhir: 110,
    aksi: "Edit",
  },
  {
    id: 5,
    tanggalJam: "2025-08-08 14:00",
    namaBarang: "Keyboard E",
    stokAwal: 120,
    stokMasuk: 50,
    stokKeluar: 0,
    stokAkhir: 170,
    aksi: "Edit",
  },
];

export default function KeluarMasukBarangTable() {
  // Handlers for each action button
  // const handleEdit = (id: number) => {
  //   console.log("Edit button clicked for item with ID:", id);
  // };

  // const handleDelete = (id: number) => {
  //   console.log("Delete button clicked for item with ID:", id);
  // };

  return (
    <div className="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-white/[0.05] dark:bg-white/[0.03]">
      <div className="max-w-full overflow-x-auto">
        <div className="min-w-[1102px]">
          <Table>
            {/* Table Header */}
            <TableHeader className="border-b border-gray-100 dark:border-white/[0.05]">
              <TableRow>
                <TableCell
                  isHeader
                  className="px-5 py-3 font-medium text-gray-500 text-start text-theme-xs dark:text-gray-400"
                >
                  No
                </TableCell>
                <TableCell
                  isHeader
                  className="px-5 py-3 font-medium text-gray-500 text-start text-theme-xs dark:text-gray-400"
                >
                  Tanggal/Jam
                </TableCell>
                <TableCell
                  isHeader
                  className="px-5 py-3 font-medium text-gray-500 text-start text-theme-xs dark:text-gray-400"
                >
                  Nama Barang
                </TableCell>
                <TableCell
                  isHeader
                  className="px-5 py-3 font-medium text-gray-500 text-start text-theme-xs dark:text-gray-400"
                >
                  Stok Awal
                </TableCell>
                <TableCell
                  isHeader
                  className="px-5 py-3 font-medium text-gray-500 text-start text-theme-xs dark:text-gray-400"
                >
                  Stok Masuk
                </TableCell>
                <TableCell
                  isHeader
                  className="px-5 py-3 font-medium text-gray-500 text-start text-theme-xs dark:text-gray-400"
                >
                  Stok Keluar
                </TableCell>
                <TableCell
                  isHeader
                  className="px-5 py-3 font-medium text-gray-500 text-start text-theme-xs dark:text-gray-400"
                >
                  Stok Akhir
                </TableCell>
                {/* <TableCell
                  isHeader
                  className="px-5 py-3 font-medium text-gray-500 text-start text-theme-xs dark:text-gray-400"
                >
                  Aksi
                </TableCell> */}
              </TableRow>
            </TableHeader>

            {/* Table Body */}
            <TableBody className="divide-y divide-gray-100 dark:divide-white/[0.05]">
              {tableData.map((barang, index) => (
                <TableRow key={barang.id}>
                  <TableCell className="px-5 py-4 sm:px-6 text-start">
                    {index + 1}
                  </TableCell>
                  <TableCell className="px-4 py-3 text-gray-500 text-start text-theme-sm dark:text-gray-400">
                    {barang.tanggalJam}
                  </TableCell>
                  <TableCell className="px-4 py-3 text-gray-500 text-start text-theme-sm dark:text-gray-400">
                    {barang.namaBarang}
                  </TableCell>
                  <TableCell className="px-4 py-3 text-gray-500 text-start text-theme-sm dark:text-gray-400">
                    {barang.stokAwal}
                  </TableCell>
                  <TableCell className="px-4 py-3 text-gray-500 text-start text-theme-sm dark:text-gray-400">
                    {barang.stokMasuk}
                  </TableCell>
                  <TableCell className="px-4 py-3 text-gray-500 text-start text-theme-sm dark:text-gray-400">
                    {barang.stokKeluar}
                  </TableCell>
                  <TableCell className="px-4 py-3 text-gray-500 text-start text-theme-sm dark:text-gray-400">
                    {barang.stokAkhir}
                  </TableCell>
                  {/* <TableCell className="px-4 py-3 text-start">
                    <button
                      className="p-2 bg-yellow-500 text-white rounded mr-2"
                      onClick={() => handleEdit(barang.id)}
                    >
                      <FaEdit />
                    </button>
                    <button
                      className="p-2 bg-red-500 text-white rounded"
                      onClick={() => handleDelete(barang.id)}
                    >
                      <FaTrash />
                    </button>
                  </TableCell> */}
                </TableRow>
              ))}
            </TableBody>
          </Table>
        </div>
      </div>
    </div>
  );
}
