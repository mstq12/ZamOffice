'use client'

import React from "react";
import {
  Table,
  TableBody,
  TableCell,
  TableHeader,
  TableRow,
} from "../ui/table";

import { FaEdit, FaTrash } from "react-icons/fa"; // Icon import

// Define the table data with dummy values
interface Kategori {
  id: number;
  namaKategori: string;
  aksi: string;
}

// Define the table data using the interface
const tableData: Kategori[] = [
  {
    id: 1,
    namaKategori: "Elektronik",
    aksi: "Edit",
  },
  {
    id: 2,
    namaKategori: "Aksesoris",
    aksi: "Edit",
  },
  {
    id: 3,
    namaKategori: "Peralatan Rumah Tangga",
    aksi: "Edit",
  },
  {
    id: 4,
    namaKategori: "Pakaian",
    aksi: "Edit",
  },
  {
    id: 5,
    namaKategori: "Makanan & Minuman",
    aksi: "Edit",
  },
];

export default function KategoriTable() {
  // Handlers for each action button
  const handleEdit = (id: number) => {
    console.log("Edit button clicked for category with ID:", id);
  };

  const handleDelete = (id: number) => {
    console.log("Delete button clicked for category with ID:", id);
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
                  Nama Kategori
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
              {tableData.map((kategori, index) => (
                <TableRow key={kategori.id}>
                  <TableCell className="px-5 py-4 sm:px-6 text-start">
                    {index + 1}
                  </TableCell>
                  <TableCell className="px-4 py-3 text-gray-500 text-start text-theme-sm dark:text-gray-400">
                    {kategori.namaKategori}
                  </TableCell>
                  <TableCell className="px-4 py-3 text-start">
                    <button
                      className="p-2 bg-yellow-500 text-white rounded mr-2"
                      onClick={() => handleEdit(kategori.id)}
                    >
                      <FaEdit />
                    </button>
                    <button
                      className="p-2 bg-red-500 text-white rounded"
                      onClick={() => handleDelete(kategori.id)}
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
