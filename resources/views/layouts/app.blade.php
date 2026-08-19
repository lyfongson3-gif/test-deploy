<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">

    <title>{{ config('app.name', 'Inventory') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">
    <!-- Page Navigation -->
     @include('layouts.navigation')
    

    <!-- Page Sidebar -->
     @include('layouts.sidebar')
    

    <!-- Page Content -->
    <div class="bg-white p-4 sm:ml-64 mt-14 bg-gray-50 h-[calc(100dvh-56px)]">
        <main>
            {{ $slot }}
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>

    <script>
        function curdOperation(config){
            return {
                data: config.defaults,
                errors: {},
                this.loading: true,

                async save() {
                    const form = new FormData(this.$refs.frm);
                    console.log('form', Object.fromEntries(form.entries()));
                    const res = await fetch(
                        config.baseUrl,{
                            method: "POST",
                            headers: {
                                Accept: "application/json"
                            },
                            body: form
                        }
                    )

                    if(res.ok){
                        this.$dispatch('close');
                        location.reload();
                    }
                    console.log('res', res);
                },

                async show(id){
                    this.data = {};
                    this.loading = true;
                    try{
                        const res = await fetch(`${config.baseUrl}/${id}`);
                        this.data = await res.json();
                        console.log("data", this.data);
                    } catch(error) {
                        console.log(error);
                    } finally {
                        this.loading = false;
                    }
                },
                async update(id) {
                    const form = new FormData(this.$refs.frm);
                    console.log('form', Object.fromEntries(form.entries()));
                    const res = await fetch(
                        `${config.baseUrl}/${id}`,
                        {
                            method: "POST",
                            headers: {
                                Accept: "application/json"
                            },
                            body: form
                        }
                    )

                    if(res.ok){
                        this.$dispatch('close');
                        location.reload();
                    }
                    console.log('res', res);
                }
            }
        }
    </script>
</body>

</html>