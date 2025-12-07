<div class="row padding-1 p-1">
    <div class="col-md-12">
        
        <div class="form-group mb-2 mb20">
            <label for="nombre" class="form-label">{{ __('Nombre') }}</label>
            <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $docente?->nombre) }}" id="nombre" placeholder="Nombre">
            {!! $errors->first('nombre', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="apellido" class="form-label">{{ __('Apellido') }}</label>
            <input type="text" name="apellido" class="form-control @error('apellido') is-invalid @enderror" value="{{ old('apellido', $docente?->apellido) }}" id="apellido" placeholder="Apellido">
            {!! $errors->first('apellido', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="ci" class="form-label">{{ __('Ci') }}</label>
            <input type="text" name="ci" class="form-control @error('ci') is-invalid @enderror" value="{{ old('ci', $docente?->ci) }}" id="ci" placeholder="Ci">
            {!! $errors->first('ci', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="profesion" class="form-label">{{ __('Profesion') }}</label>
            <input type="text" name="profesion" class="form-control @error('profesion') is-invalid @enderror" value="{{ old('profesion', $docente?->profesion) }}" id="profesion" placeholder="Profesion">
            {!! $errors->first('profesion', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="carrera_id" class="form-label">{{ __('Carrera Id') }}</label>
            <input type="text" name="carrera_id" class="form-control @error('carrera_id') is-invalid @enderror" value="{{ old('carrera_id', $docente?->carrera_id) }}" id="carrera_id" placeholder="Carrera Id">
            {!! $errors->first('carrera_id', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="materia_id" class="form-label">{{ __('Materia Id') }}</label>
            <input type="text" name="materia_id" class="form-control @error('materia_id') is-invalid @enderror" value="{{ old('materia_id', $docente?->materia_id) }}" id="materia_id" placeholder="Materia Id">
            {!! $errors->first('materia_id', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

    </div>
    <div class="col-md-12 mt20 mt-2">
        <button type="submit" class="btn btn-primary">{{ __('Submit') }}</button>
    </div>
</div>