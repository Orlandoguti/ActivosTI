
        <table id="facarticulo">
            <thead>
                <tr id="fa">                    
                    <th>Carrera</th>
                    <th>Codigo</th>
                    <th>Materia</th>
                    <th>Docente</th>
                    <th>Paralelo</th>
                    <th>Aula</th>
                </tr>
            </thead>
            <tbody>
                @php $contador = 0; @endphp <!-- Initialize $contador -->
                @foreach ($materiasadmin as $r)
                <tr>
                    <td>{{$r->nombre_carrera}}</td>
                    <td>{{$r->codigo}}</td>
                    <td>{{$r->materia}}</td>
                    <td>{{ $r->docente}}</td>
                    <td>{{$r->paralelo}}</td>
                    <td>{{$r->nombre_ambiente}}</td>                          
                </tr>
                @php $contador++; @endphp <!-- Increment $contador in each iteration -->
                @endforeach
            </tbody>
        </table>
        <table class="izquierda">
            <tr>
                <th colspan="4">Total Materias:</th>
                <td>{{ $contador }}</td>
            </tr>
        </table>

