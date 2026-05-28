<x-layout>

    <div class="page-header" id="banner">
        <div class="row">
            <div class="col-2">
                <img class="img-category" src="" alt="">
            </div>
            <div class="col-4">
                <h1>Stardew Valley</h1>
                <p class="lead">0 <i class="fa-solid fa-users"></i> </p>
            </div>
        </div>
    </div>
    <div class="bs-docs-section clearfix">
        <div class="row">
            <table class="table-striped table-bordered table">
                <thead>
                    <tr>
                        <th scope="col">Avatar</th>
                        <th scope="col">Nom d'utilisateur</th>
                        <th scope="col">Titre</th>
                        <th scope="col">Viewers</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><img src="#avatar"></td>
                        <td scope="row"><a href="#question3">Utilisateur</a></td>
                        <td>Titre</td>
                        <td>Spectateurs</td>
                        <td><a href="#question4"><i class="fa-solid fa-pen-to-square"></i></a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>


    @push('styles')
        <link rel="stylesheet" href="{{ asset('styles/q2.css') }}">
    @endpush

</x-layout>
