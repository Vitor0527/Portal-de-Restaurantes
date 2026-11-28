<div>
    <label for="image">Imagem (opcional)</label>
    <p id="image-help">JPEG, PNG ou WebP, até 2 MB. Se escolher uma nova imagem, substituirá a atual.</p>
    @if($record->image_url)
        <img class="image-preview" src="{{ $record->image_url }}" alt="Imagem atual de {{ $record->name }}">
        <label class="checkbox"><input type="checkbox" name="remove_image" value="1" @checked(old('remove_image'))> Remover a imagem atual</label>
    @endif
    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" aria-describedby="image-help">
    @error('image')<p class="field-error">{{ $message }}</p>@enderror
    @error('remove_image')<p class="field-error">{{ $message }}</p>@enderror
    <p class="form-help">Se houver um erro ao guardar, selecione novamente o ficheiro antes de tentar outra vez.</p>
</div>
