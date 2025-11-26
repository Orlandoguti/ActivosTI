
        <table id="facarticulo">
            <thead>
                <tr id="fa">
                    <th>#</th>
                    <th>Ambiente</th>
                    <th>Tipó</th>
                    <th>Accesorio</th>
                    <th>Capacidad</th>
                    <th>Turno Mañana</th>
                    <th>Turno Tarde</th>
                    <th>Turno Noche</th>
                </tr>
            </thead>
            <tbody>
                @php $contador = 0; @endphp <!-- Initialize $contador -->
                @foreach ($ambientes as $r)
                <tr>
                    <td>{{$contador}}</td>
                    <td>{{$r->nombre}}</td>
                    <td>{{$r->tipo}}</td>
                    <td>{{$r->accesorio}}</td>
                    <td>{{ $r->capacidad}}</td>
                    <td>{{round($r->porcentaje_ocupacion1) }}</td>
                    <td>{{round($r->porcentaje_ocupacion2) }}</td>  
                    <td>{{round($r->porcentaje_ocupacion3) }}</td>  

                </tr>
                @php $contador++; @endphp <!-- Increment $contador in each iteration -->
                @endforeach
            </tbody>
        </table>
        <table class="izquierda">
            <tr>
                <th colspan="3">Total Ambientes:</th>
                <td>{{ $contador }}</td>
            </tr>
        </table>

