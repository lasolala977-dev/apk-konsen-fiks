{{-- 
    Komponen: User Navbar
    Kondisi Sebelumnya: Kode struktur navbar (<header>...</header>) sepanjang hampir 100 baris disalin tempel secara manual dan berulang kali di seluruh halaman pengguna. Sangat rentan terjadi kesalahan atau inkonsistensi jika ada perubahan desain.
    Perubahan: Diekstrak menjadi komponen mandiri ini dari halaman home, cars, dan halaman user lainnya.
    Manfaat Ekstraksi:
    1. Clean Code: File view utama menjadi lebih bersih dan ringkas.
    2. Maintainable: Perubahan pada navbar user hanya perlu dilakukan di satu file ini.
    3. Konsistensi: Memastikan tampilan navbar sama persis di seluruh halaman user.
--}}
<header>
          <nav class="bg-sec-600 border-gray-200 px-4 lg:px-6 py-4 mb-8">
              <div class="flex flex-wrap justify-between items-center mx-auto max-w-7xl">
                  <!-- LOGO -->
                  <a href="/home" class="flex items-center">
                      <img loading="lazy" src="/storage/logos/loogo2.png" class="mr-3 h-12" alt="Logo" />
                  </a>

                  <!-- User Menu / Auth Buttons -->
                  <div class="flex items-center lg:order-2">
                      @if (!session('user_login'))
                          <a href="/">
                              <button type="button"
                                  class="px-4 lg:px-5 py-2 lg:py-2.5 mr-2 text-white bg-linear-to-br from-orange-400 to-orange-500 hover:bg-gradient-to-bl font-medium rounded-lg text-sm">
                                  Masuk
                              </button>
                          </a>
                          <a href="/register">
                              <button
                                  class="relative inline-flex items-center justify-center p-0.5 overflow-hidden text-sm font-medium text-gray-900 rounded-lg group bg-gradient-to-br from-red-200 via-red-300 to-yellow-200 group-hover:from-red-200 group-hover:via-red-300 group-hover:to-yellow-200">
                                  <span
                                      class="relative px-5 py-2.5 transition-all ease-in duration-75 bg-white text-black rounded-md group-hover:bg-opacity-0">
                                      Daftar Sekarang
                                  </span>
                              </button>
                          </a>
                      @else
                          {{-- Client Dropdown --}}
                          <button id="dropdownDefaultButton" data-dropdown-toggle="dropdown"
                              class="text-black bg-pr-400 hover:bg-pr-600 font-medium rounded-lg text-sm px-3 py-2.5 text-center inline-flex items-center"
                              type="button">
                              <img loading="lazy" src="/storage/images/user.png" width="24" alt="user icon"
                                  class="mr-3">
                              {{ session('user_name') ?? 'Guest' }}
                              <svg class="w-4 h-4 ml-2" aria-hidden="true" fill="none" stroke="currentColor"
                                  viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M19 9l-7 7-7-7"></path>
                              </svg>
                          </button>

                          <!-- Dropdown menu -->
                          <div id="dropdown"
                              class="z-10 hidden bg-white divide-y divide-gray-100 rounded-lg shadow w-44">
                              <ul class="py-2 text-sm text-gray-700" aria-labelledby="dropdownDefaultButton">
                                  <li>
                                      <a href="/profile" class="block px-4 py-2 hover:bg-pr-200">Profile</a>
                                  </li>
                                  <li>
                                      <a href="{{ route('my-reservations') }}"
                                      class="block px-4 py-2 hover:bg-pr-200">Reservasi Saya</a>
                                  </li>
                                  <li>
                                      <a class="block px-4 py-2 hover:bg-pr-200" href="/logout"
                                          onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                          Logout
                                      </a>
                                      <form id="logout-form" action="/logout" method="POST" class="hidden">
                                          @csrf
                                      </form>
                                  </li>
                              </ul>
                          </div>
                      @endif
                  </div>

                  <!-- Menu -->
                  <div class="hidden justify-between items-center w-full lg:flex lg:w-auto lg:order-1" id="mobile-menu">
                      <ul class="flex flex-col mt-4 font-medium lg:flex-row lg:space-x-8 lg:mt-0">
                          <li>
                              <a href="/home" class="block py-2 pr-4 pl-3 text-gray-700 hover:text-orange-500 lg:p-0">
                                  <div class="group text-center">
                                      <div class="group-hover:cursor-pointer">Beranda</div>
                                      <div
                                          class="block invisible bg-orange-500 w-12 h-1 rounded-md text-center -bottom-1 mx-auto relative group-hover:visible">
                                      </div>
                                  </div>
                              </a>
                          </li>
                          <li>
                              <a href="/cars" class="block py-2 pr-4 pl-3 text-gray-700 hover:text-orange-500 lg:p-0">
                                  <div class="group text-center">
                                      <div class="group-hover:cursor-pointer">Mobil</div>
                                      <div
                                          class="block invisible bg-orange-500 w-8 h-1 rounded-md text-center -bottom-1 mx-auto relative group-hover:visible">
                                      </div>
                                  </div>
                              </a>
                          </li>
                      </ul>
                  </div>
              </div>
          </nav>
      </header>