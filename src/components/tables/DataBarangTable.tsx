'use client'

import React from "react";
import {
  Table,
  TableBody,
  TableCell,
  TableHeader,
  TableRow,
} from "../ui/table";

import {FaEdit, FaTrash, FaBox } from "react-icons/fa";

// import Badge from "../ui/badge/Badge";
// import Image from "next/image";

// Define the table data with dummy values
interface Barang {
  id: number;
  namaBarang: string;
  sku: string;
  kategori: string;
  hargaBeli: string;
  hargaJual: string;
  stok: number;
  aksi: string;
}

// Define the table data using the interface
const tableData: Barang[] = [
  {
    id: 1,
    namaBarang: "Smartphone A",
    sku: "ABC123",
    kategori: "Elektronik",
    hargaBeli: "2.5K",
    hargaJual: "3.5K",
    stok: 100,
    aksi: "Edit",
  },
  {
    id: 2,
    namaBarang: "Laptop B",
    sku: "XYZ456",
    kategori: "Elektronik",
    hargaBeli: "5.0K",
    hargaJual: "7.0K",
    stok: 50,
    aksi: "Edit",
  },
  {
    id: 3,
    namaBarang: "Mouse C",
    sku: "DEF789",
    kategori: "Aksesoris",
    hargaBeli: "200",
    hargaJual: "300",
    stok: 150,
    aksi: "Edit",
  },
  {
    id: 4,
    namaBarang: "Headphone D",
    sku: "GHI012",
    kategori: "Aksesoris",
    hargaBeli: "1.0K",
    hargaJual: "1.5K",
    stok: 80,
    aksi: "Edit",
  },
  {
    id: 5,
    namaBarang: "Keyboard E",
    sku: "JKL345",
    kategori: "Aksesoris",
    hargaBeli: "500",
    hargaJual: "700",
    stok: 120,
    aksi: "Edit",
  },
];

export default function DataBarangTable() {

  // Handlers for each action button
  const handleStok = (id: number) => {
    console.log("Stok button clicked for item with ID:", id);
  };

  const handleEdit = (id: number) => {
    console.log("Edit button clicked for item with ID:", id);
  };

  const handleDelete = (id: number) => {
    console.log("Delete button clicked for item with ID:", id);
  };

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
                  Nama Barang
                </TableCell>
                <TableCell
                  isHeader
                  className="px-5 py-3 font-medium text-gray-500 text-start text-theme-xs dark:text-gray-400"
                >
                  SKU
                </TableCell>
                <TableCell
                  isHeader
                  className="px-5 py-3 font-medium text-gray-500 text-start text-theme-xs dark:text-gray-400"
                >
                  Kategori
                </TableCell>
                <TableCell
                  isHeader
                  className="px-5 py-3 font-medium text-gray-500 text-start text-theme-xs dark:text-gray-400"
                >
                  Harga Beli
                </TableCell>
                <TableCell
                  isHeader
                  className="px-5 py-3 font-medium text-gray-500 text-start text-theme-xs dark:text-gray-400"
                >
                  Harga Jual
                </TableCell>
                <TableCell
                  isHeader
                  className="px-5 py-3 font-medium text-gray-500 text-start text-theme-xs dark:text-gray-400"
                >
                  Stok
                </TableCell>
                <TableCell
                  isHeader
                  className="px-5 py-3 font-medium text-gray-500 text-start text-theme-xs dark:text-gray-400"
                >
                  Aksi
                </TableCell>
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
                    {barang.namaBarang}
                  </TableCell>
                  <TableCell className="px-4 py-3 text-gray-500 text-start text-theme-sm dark:text-gray-400">
                    {barang.sku}
                  </TableCell>
                  <TableCell className="px-4 py-3 text-gray-500 text-start text-theme-sm dark:text-gray-400">
                    {barang.kategori}
                  </TableCell>
                  <TableCell className="px-4 py-3 text-gray-500 text-start text-theme-sm dark:text-gray-400">
                    {barang.hargaBeli}
                  </TableCell>
                  <TableCell className="px-4 py-3 text-gray-500 text-start text-theme-sm dark:text-gray-400">
                    {barang.hargaJual}
                  </TableCell>
                  <TableCell className="px-4 py-3 text-gray-500 text-start text-theme-sm dark:text-gray-400">
                    {barang.stok}
                  </TableCell>
                  <TableCell className="px-4 py-3 text-start">
                      <button
                        className="px-4 py-2 bg-blue-500 text-white rounded mr-2"
                        onClick={() => handleStok(barang.id)}
                      >
                        <FaBox/>
                      </button>
                      <button
                        className="px-4 py-2 bg-yellow-500 text-white rounded mr-2"
                        onClick={() => handleEdit(barang.id)}
                      >
                        <FaEdit />
                      </button>
                      <button
                        className="px-4 py-2 bg-red-500 text-white rounded"
                        onClick={() => handleDelete(barang.id)}
                      >
                        <FaTrash />
                      </button>
                    </TableCell>
                </TableRow>
              ))}
            </TableBody>
          </Table>
        </div>
      </div>
    </div>
  );
}
