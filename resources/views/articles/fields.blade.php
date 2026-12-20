<div>
    <label for="section">القسم</label>
    <select name="section" id="section">
        <option value="">منوّعات</option>
        @foreach(\App\Models\Article::SECTIONS as $name)
            <option @selected(old('section',$article->section ?? '') === $name)>{{ $name }}</option>
        @endforeach
    </select>
</div>
<fieldset>
    <legend>غلاف المقال</legend>
    @php
        $current = isset($article) && $article->uploadedCover();
        $choice = old('cover', $current ? 'keep' : ($article->cover ?? ''));
    @endphp
    @if($current)
        <label class="row">
            <input type="radio" name="cover" value="keep" @checked($choice === 'keep')>
            الاحتفاظ بالغلاف الحالي
            <img width="128" src="{{ $article->coverUrl() }}" alt="الغلاف الحالي">
        </label>
    @endif
    <label class="row">
        <input type="radio" name="cover" value="upload" @checked($choice === 'upload')>
        رفع صورة من جهازي
    </label>
    <input id="cover-file" name="cover_file" type="file" accept="image/jpeg,image/png,image/webp"
           aria-label="اختيار صورة الغلاف" aria-describedby="cover-hint">
    <p id="cover-hint" class="meta">JPG أو PNG أو WebP حتى ٢ ميغابايت. يُفضّل اختيار صورة أفقية.</p>
    <img hidden id="cover-preview" width="320" alt="معاينة الغلاف الجديد">
    <p class="mt-4">أو اختر غلافًا مقترحًا</p>
    <div class="covers">
    @foreach(\App\Models\Article::COVERS as $key=>$name)
        <label><img src="{{ asset('mihbar/'.$key.'-card.webp') }}" alt="">
        <input type="radio" name="cover" value="{{ $key }}" @checked($choice === $key)> {{ $name }}</label>
    @endforeach
    </div>
    <label><input type="radio" name="cover" value="" @checked(!$choice)> اختيار تلقائي</label>
</fieldset>
<div>
    <label for="intro">مقدمة قصيرة (اختيارية)</label>
    <textarea id="intro" name="intro" rows="2" maxlength="500">{{ old('intro',$article->intro ?? '') }}</textarea>
</div>
<p class="meta">اترك سطرًا فارغًا بين الفقرات. ابدأ فقرة بعلامة <bdi dir="ltr">## </bdi> لعنوان فرعي أو <bdi dir="ltr">&gt; </bdi> لاقتباس.</p>
