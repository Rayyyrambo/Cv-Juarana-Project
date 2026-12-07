@extends('layouts.admin')
@section('title', 'Project')


@section('content')
    <div class="flex-1 overflow-y-auto ">
        <div class="container  mx-auto px-4 lg:px-8 py-8">
            <div class="w-full flex flex-wrap justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Create Project</h2>
            </div>
            @if ($errors->any())
                <div class="w-full px-3 py-2 bg-red-500 text-white mb-3 mt-3 rounded">
                    <strong class="font-bold">Gagal menyimpan data:</strong>
                    <ul class="mt-1 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="w-full  ">
                <div
                    class="lg:w-5/6 w-full container mx-auto shadow-xl rounded-xl bg-blue-400 border border-white py-5  px-3">
                    <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="lg:flex lg:justify-between ">
                            <div class="lg:w-96 w-full px-3 mb-3 mt-3">
                                <label for="nama_project" class="text-lg font-semibold  text-gray-800">Nama Project</label>
                                <input type="text" class="w-full border-sky-800 bg-indigo-200  rounded-lg"
                                    name="name_project" id="nama_project" placeholder="Silahkan isi project"required>
                            </div>
                            <div class="lg:w-96 w-full px-3 mt-3 ">
                                <label for="alamat_project" class="text-lg font-semibold  text-gray-800">Alamat Project</label>
                                <input type="text" class="w-full border-sky-800 bg-indigo-200  rounded-lg"
                                    name="alamat_project" id="alamat_project" placeholder="Silahkan isi harga stock"required>
                            </div>
                            <div class="lg:w-48 w-full px-3 mb-3 mt-3 ">
                                <label for="date" class="text-lg font-semibold  text-gray-800">Tanggal Project </label>
                                <input type="date" id="date" class="w-full border-sky-800 bg-indigo-200  rounded-lg"
                                    name="tanggal_project" placeholder="Silahkan isi tanggal"required>
                            </div>
                        </div>

                        <div class="w-full  px-3 mb-3 mt-3">
                            <label for="image" class="text-lg font-semibold  text-gray-800">Gambar</label>
                            <input type="file" id="image" class="w-full border border-sky-800 bg-blue-500  rounded-lg"
                                name="image" placeholder="Silahkan isi produk">
                        </div>
                        <div class="w-full px-3 mb-3 mt-3">
                            <label for="description" class="text-lg font-semibold  text-gray-800">Description</label>
                            <textarea name="description" id="description"
                                class="w-full border-sky-800 bg-indigo-200 derror rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500"
                                cols="30" rows="10" placeholder="Silahkan isi pesan anda"></textarea>
                        </div>
                        <div class="w-full px-5 mt-5">
                            <button type="submit"
                                class="bg-white font-bold text-blue-800 shadow-lg border border-blue-800
                            hover:bg-blue-800 hover:text-white hover:-translate-y-1 hover:shadow-lg hover:shadow-blue-800 transition duration-200 ease-in-out
                             px-3 py-2 rounded-lg ">
                                Simpan
                            </button>
                        </div>
                    </form>

                </div>

            </div>


        </div>
    </div>
@endsection
