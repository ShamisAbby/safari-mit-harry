<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;">
<!-- Left Column -->
<div>
    <!-- Basic Info -->
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-info-circle"></i> Basic Information</h3></div>
        <div class="card-body">
            <div class="form-group">
                <label class="form-label">Category *</label>
                <select name="category_id" class="form-control" required>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id', $tour->category_id ?? '') == $cat->id ? 'selected' : '' }}>{{ $cat->name_de }} ({{ $cat->type }})</option>
                    @endforeach
                </select>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label class="form-label">Title (German) *</label>
                    <input type="text" name="title_de" class="form-control" value="{{ old('title_de', $tour->title_de ?? '') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Title (English)</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $tour->title ?? '') }}">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Overview (German)</label>
                <textarea name="overview_de" class="form-control" rows="4">{{ old('overview_de', $tour->overview_de ?? '') }}</textarea>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label class="form-label">Duration (DE)</label>
                    <input type="text" name="duration_de" class="form-control" value="{{ old('duration_de', $tour->duration_de ?? '') }}" placeholder="z.B. 6 Tage / 5 Nächte">
                </div>
                <div class="form-group">
                    <label class="form-label">Duration (EN)</label>
                    <input type="text" name="duration" class="form-control" value="{{ old('duration', $tour->duration ?? '') }}">
                </div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label class="form-label">Location (DE)</label>
                    <input type="text" name="location_de" class="form-control" value="{{ old('location_de', $tour->location_de ?? '') }}" placeholder="z.B. Serengeti, Tansania">
                </div>
                <div class="form-group">
                    <label class="form-label">Location (EN)</label>
                    <input type="text" name="location" class="form-control" value="{{ old('location', $tour->location ?? '') }}">
                </div>
            </div>
        </div>
    </div>

    <!-- Pricing -->
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-dollar-sign"></i> Pricing & Capacity</h3></div>
        <div class="card-body">
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label class="form-label">Adult Price (EUR) *</label>
                    <input type="number" name="adult_price" class="form-control" value="{{ old('adult_price', $tour->adult_price ?? 0) }}" step="0.01" min="0" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Child Price (EUR)</label>
                    <input type="number" name="child_price" class="form-control" value="{{ old('child_price', $tour->child_price ?? 0) }}" step="0.01" min="0">
                </div>
                <div class="form-group">
                    <label class="form-label">Min Pax</label>
                    <input type="number" name="min_pax" class="form-control" value="{{ old('min_pax', $tour->min_pax ?? 1) }}" min="1">
                </div>
                <div class="form-group">
                    <label class="form-label">Max Pax</label>
                    <input type="number" name="max_pax" class="form-control" value="{{ old('max_pax', $tour->max_pax ?? 20) }}" min="1">
                </div>
            </div>
            {{--
                Guide language & tour type.
                Leave "Noch nicht festgelegt" selected until the real answer for
                this tour is known: the frontend then shows nothing at all,
                rather than implying a German-speaking guide.
            --}}
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label class="form-label">Guide-Sprache <span style="font-weight:400;color:#888;">(shown on the tour page)</span></label>
                    <select name="guide_language" class="form-control">
                        @foreach(['' => '— Noch nicht festgelegt (wird nicht angezeigt)', 'de' => 'Deutsch', 'en' => 'Englisch', 'de_en' => 'Deutsch oder Englisch (auf Anfrage)'] as $val => $lbl)
                        <option value="{{ $val }}" {{ (string) old('guide_language', $tour->guide_language ?? '') === (string) $val ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Tour-Art</label>
                    <select name="tour_type" class="form-control">
                        @foreach(['' => '— Noch nicht festgelegt (wird nicht angezeigt)', 'private' => 'Private Tour', 'shared' => 'Gruppentour (shared)'] as $val => $lbl)
                        <option value="{{ $val }}" {{ (string) old('tour_type', $tour->tour_type ?? '') === (string) $val ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label class="form-label">Currency</label>
                    <select name="currency" class="form-control">
                        <option value="EUR" {{ old('currency', $tour->currency ?? 'EUR') == 'EUR' ? 'selected' : '' }}>EUR (€)</option>
                        <option value="USD" {{ old('currency', $tour->currency ?? '') == 'USD' ? 'selected' : '' }}>USD ($)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $tour->sort_order ?? 0) }}" min="0">
                </div>
            </div>

            <!-- Price Visibility Toggle -->
            <div style="background:#fff8e8;border:1px solid #f0c842;border-radius:10px;padding:16px 20px;margin-top:8px;display:flex;align-items:center;justify-content:space-between;gap:16px;">
                <div>
                    <div style="font-weight:600;font-size:14px;color:#92400e;"><i class="fas fa-eye-slash" style="margin-right:6px;"></i> Hide Price from Guests</div>
                    <div style="font-size:12px;color:#78350f;margin-top:3px;">When enabled, price is hidden and guests see only an Enquiry form. When disabled, both Booking and Enquiry options are shown.</div>
                </div>
                <label style="display:flex;align-items:center;gap:10px;cursor:pointer;flex-shrink:0;">
                    <input type="hidden" name="price_hidden" value="0">
                    <input type="checkbox" name="price_hidden" value="1" id="price_hidden_toggle"
                        {{ old('price_hidden', $tour->price_hidden ?? false) ? 'checked' : '' }}
                        style="width:18px;height:18px;accent-color:#D4A017;cursor:pointer;">
                    <span style="font-size:13px;font-weight:600;color:#92400e;" id="price_hidden_label">
                        {{ old('price_hidden', $tour->price_hidden ?? false) ? 'Hidden' : 'Visible' }}
                    </span>
                </label>
            </div>
            <script>
            document.getElementById('price_hidden_toggle').addEventListener('change', function() {
                document.getElementById('price_hidden_label').textContent = this.checked ? 'Hidden' : 'Visible';
            });
            </script>
        </div>
    </div>

    <!-- Inclusions -->
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-check-circle"></i> Inclusions</h3>
            <button type="button" onclick="addItem('inclusions')" class="btn btn-outline btn-sm"><i class="fas fa-plus"></i> Add</button>
        </div>
        <div class="card-body" id="inclusions-container">
            @php $inclusions = old('inclusions', isset($tour) ? $tour->inclusions->map(fn($i) => ['item_de'=>$i->item_de,'item'=>$i->item])->toArray() : []) @endphp
            @foreach($inclusions as $idx => $inc)
            <div style="display:grid;grid-template-columns:1fr 1fr auto;gap:8px;margin-bottom:8px;" class="item-row">
                <input type="text" name="inclusions[{{ $idx }}][item_de]" value="{{ $inc['item_de'] ?? '' }}" placeholder="Deutsch" class="form-control">
                <input type="text" name="inclusions[{{ $idx }}][item]" value="{{ $inc['item'] ?? '' }}" placeholder="English" class="form-control">
                <button type="button" onclick="this.closest('.item-row').remove()" class="btn btn-danger btn-sm"><i class="fas fa-times"></i></button>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Exclusions -->
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-times-circle"></i> Exclusions</h3>
            <button type="button" onclick="addItem('exclusions')" class="btn btn-outline btn-sm"><i class="fas fa-plus"></i> Add</button>
        </div>
        <div class="card-body" id="exclusions-container">
            @php $exclusions = old('exclusions', isset($tour) ? $tour->exclusions->map(fn($i) => ['item_de'=>$i->item_de,'item'=>$i->item])->toArray() : []) @endphp
            @foreach($exclusions as $idx => $exc)
            <div style="display:grid;grid-template-columns:1fr 1fr auto;gap:8px;margin-bottom:8px;" class="item-row">
                <input type="text" name="exclusions[{{ $idx }}][item_de]" value="{{ $exc['item_de'] ?? '' }}" placeholder="Deutsch" class="form-control">
                <input type="text" name="exclusions[{{ $idx }}][item]" value="{{ $exc['item'] ?? '' }}" placeholder="English" class="form-control">
                <button type="button" onclick="this.closest('.item-row').remove()" class="btn btn-danger btn-sm"><i class="fas fa-times"></i></button>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Itinerary -->
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-map-marked-alt"></i> Itinerary</h3>
            <button type="button" onclick="addItinerary()" class="btn btn-outline btn-sm"><i class="fas fa-plus"></i> Add Day</button>
        </div>
        <div class="card-body" id="itineraries-container">
            @php $itineraries = old('itineraries', isset($tour) ? $tour->itineraries->map(fn($i) => ['title_de'=>$i->title_de??$i->title,'title'=>$i->title,'description_de'=>$i->description_de??$i->description,'description'=>$i->description,'meals'=>$i->meals,'accommodation'=>$i->accommodation])->toArray() : []) @endphp
            @foreach($itineraries as $idx => $itin)
            <div style="border:1px solid #e2e8f0;border-radius:10px;padding:16px;margin-bottom:12px;" class="itin-row">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">
                    <div>
                        <label class="form-label">Title (DE) - Day {{ $idx+1 }}</label>
                        <input type="text" name="itineraries[{{ $idx }}][title_de]" value="{{ $itin['title_de'] ?? '' }}" class="form-control">
                    </div>
                    <div>
                        <label class="form-label">Meals</label>
                        <input type="text" name="itineraries[{{ $idx }}][meals]" value="{{ $itin['meals'] ?? '' }}" class="form-control" placeholder="Frühstück, Mittagessen...">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Description (DE)</label>
                    <textarea name="itineraries[{{ $idx }}][description_de]" class="form-control" rows="3">{{ $itin['description_de'] ?? '' }}</textarea>
                </div>
                <button type="button" onclick="this.closest('.itin-row').remove()" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Remove</button>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Right Column -->
<div>
    <!-- Featured Image -->
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-image"></i> Featured Image</h3></div>
        <div class="card-body">
            @if(isset($tour) && $tour->featured_image)
            <div style="position:relative;margin-bottom:12px;">
                <img src="{{ asset('storage/'.$tour->featured_image) }}"
                     style="width:100%;height:160px;object-fit:cover;border-radius:10px;"
                     id="featured-preview">
                <div style="position:absolute;top:8px;right:8px;background:rgba(0,0,0,0.6);color:white;font-size:10px;padding:3px 8px;border-radius:4px;">Aktuell</div>
            </div>
            @else
            <img id="featured-preview" src="#" alt="" style="display:none;width:100%;height:160px;object-fit:cover;border-radius:10px;margin-bottom:12px;">
            @endif
            <input type="file" name="featured_image" class="form-control" accept="image/*"
                   onchange="previewFeatured(event)">
            <p style="font-size:11px;color:#94a3b8;margin-top:6px;"><i class="fas fa-info-circle"></i> JPG, PNG, WebP – max. 8 MB</p>
        </div>
    </div>

    <!-- ── Gallery Images ───────────────────────────────────────────────── -->
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header" style="justify-content:space-between;">
            <h3 class="card-title"><i class="fas fa-images"></i> Gallery Images</h3>
            <span style="font-size:12px;color:#94a3b8;" id="gallery-count-badge">
                @if(isset($tour)) {{ $tour->galleries->count() }} images @else 0 images @endif
            </span>
        </div>
        <div class="card-body" style="padding:16px;">

            {{-- ── Existing images (edit mode) ── --}}
            @if(isset($tour) && $tour->galleries->count() > 0)
            <p style="font-size:12px;font-weight:600;color:#475569;margin-bottom:10px;text-transform:uppercase;letter-spacing:1px;">Existing Images</p>
            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:20px;" id="existing-gallery-grid">
                @foreach($tour->galleries->sortBy('sort_order') as $gallery)
                <div style="position:relative;border-radius:10px;overflow:hidden;aspect-ratio:4/3;background:#f1f5f9;" id="gal-item-{{ $gallery->id }}">
                    <img src="{{ asset('storage/'.$gallery->image) }}"
                         style="width:100%;height:100%;object-fit:cover;"
                         loading="lazy"
                         alt="Gallery image">
                    {{-- Delete checkbox –– submitted with the form --}}
                    <label style="position:absolute;top:6px;right:6px;width:26px;height:26px;cursor:pointer;z-index:10;"
                           title="Mark for deletion">
                        <input type="checkbox"
                               name="delete_gallery_ids[]"
                               value="{{ $gallery->id }}"
                               class="gallery-delete-cb"
                               onchange="markForDeletion(this, {{ $gallery->id }})"
                               style="display:none;">
                        <div class="del-btn" style="width:26px;height:26px;border-radius:50%;background:rgba(239,68,68,0.85);display:flex;align-items:center;justify-content:center;opacity:0;transition:opacity 0.2s;">
                            <i class="fas fa-times" style="color:white;font-size:11px;"></i>
                        </div>
                    </label>
                    {{-- Delete overlay --}}
                    <div class="del-overlay" id="del-overlay-{{ $gallery->id }}"
                         style="display:none;position:absolute;inset:0;background:rgba(239,68,68,0.55);display:none;align-items:center;justify-content:center;">
                        <span style="color:white;font-size:10px;font-weight:700;background:rgba(239,68,68,0.9);padding:3px 8px;border-radius:4px;">LÖSCHEN</span>
                    </div>
                </div>
                @endforeach
            </div>
            @endif

            {{-- ── New image upload drop zone ── --}}
            <p style="font-size:12px;font-weight:600;color:#475569;margin-bottom:10px;text-transform:uppercase;letter-spacing:1px;">
                @if(isset($tour) && $tour->galleries->count() > 0) Add More Images @else Upload Images @endif
            </p>

            {{-- Drop zone --}}
            <div id="gallery-drop-zone"
                 onclick="document.getElementById('gallery-input').click()"
                 ondragover="event.preventDefault();this.style.borderColor='var(--admin-gold)'"
                 ondragleave="this.style.borderColor='#e2e8f0'"
                 ondrop="handleGalleryDrop(event)"
                 style="border:2px dashed #e2e8f0;border-radius:12px;padding:28px 16px;text-align:center;cursor:pointer;transition:border-color 0.2s;background:#fafafa;">
                <i class="fas fa-cloud-upload-alt" style="font-size:32px;color:#cbd5e1;margin-bottom:10px;display:block;"></i>
                <p style="font-size:13px;font-weight:600;color:#64748b;margin-bottom:4px;">Bilder hier ablegen oder klicken zum Hochladen</p>
                <p style="font-size:11px;color:#94a3b8;">JPG, PNG, WebP – max. 8 MB pro Bild – bis zu 30 Bilder</p>
                <input type="file"
                       id="gallery-input"
                       name="gallery_images[]"
                       multiple
                       accept="image/*"
                       style="display:none;"
                       onchange="previewGalleryImages(this.files)">
            </div>

            {{-- Preview grid for newly selected images --}}
            <div id="gallery-preview-grid"
                 style="display:none;display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-top:14px;">
            </div>

            {{-- Counter --}}
            <p id="gallery-new-count" style="font-size:11px;color:#94a3b8;margin-top:8px;display:none;">
                <i class="fas fa-check-circle" style="color:#10b981;"></i>
                <span id="gallery-new-count-num">0</span> neue Bilder ausgewählt
            </p>
        </div>
    </div>

    <!-- Status & Options -->
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-toggle-on"></i> Status</h3></div>
        <div class="card-body">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
                <label class="form-label" style="margin:0;">Active</label>
                <label class="toggle">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $tour->is_active ?? true) ? 'checked' : '' }}>
                    <span class="toggle-slider"></span>
                </label>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <label class="form-label" style="margin:0;">Featured</label>
                <label class="toggle">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $tour->is_featured ?? false) ? 'checked' : '' }}>
                    <span class="toggle-slider"></span>
                </label>
            </div>
        </div>
    </div>

    <!-- Video URL -->
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-video"></i> Video</h3></div>
        <div class="card-body">
            <div class="form-group">
                <label class="form-label">YouTube/Video URL</label>
                <input type="url" name="video_url" class="form-control" value="{{ old('video_url', $tour->video_url ?? '') }}" placeholder="https://youtube.com/...">
            </div>
        </div>
    </div>

    <!-- SEO -->
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-search"></i> SEO</h3></div>
        <div class="card-body">
            <div class="form-group">
                <label class="form-label">SEO Title (DE)</label>
                <input type="text" name="seo_title_de" class="form-control" value="{{ old('seo_title_de', $tour->seo_title_de ?? '') }}" placeholder="Max 70 chars">
                <div style="font-size:11px;color:#94a3b8;margin-top:4px;" id="seo-title-count">0 / 70</div>
            </div>
            <div class="form-group">
                <label class="form-label">SEO Description (DE)</label>
                <textarea name="seo_description_de" class="form-control" rows="3" placeholder="Max 160 chars" id="seo-desc">{{ old('seo_description_de', $tour->seo_description_de ?? '') }}</textarea>
                <div style="font-size:11px;color:#94a3b8;margin-top:4px;" id="seo-desc-count">0 / 160</div>
            </div>
            <div class="form-group">
                <label class="form-label">Keywords</label>
                <input type="text" name="seo_keywords" class="form-control" value="{{ old('seo_keywords', $tour->seo_keywords ?? '') }}" placeholder="keyword1, keyword2...">
            </div>
        </div>
    </div>

    <!-- Accommodations -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-hotel"></i> Accommodations</h3>
            <button type="button" onclick="addAccommodation()" class="btn btn-outline btn-sm"><i class="fas fa-plus"></i></button>
        </div>
        <div class="card-body" id="accommodations-container">
            @php $accommodations = old('accommodations', isset($tour) ? $tour->accommodations->map(fn($a) => ['name'=>$a->name,'category'=>$a->category,'price_per_person'=>$a->price_per_person,'room_type'=>$a->room_type,'min_pax'=>$a->min_pax,'max_pax'=>$a->max_pax,'description_de'=>$a->description_de])->toArray() : []) @endphp
            @foreach($accommodations as $idx => $acc)
            <div style="border:1px solid #e2e8f0;border-radius:8px;padding:12px;margin-bottom:10px;" class="acc-row">
                <input type="text" name="accommodations[{{ $idx }}][name]" value="{{ $acc['name'] ?? '' }}" placeholder="Name" class="form-control" style="margin-bottom:8px;">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:8px;">
                    <select name="accommodations[{{ $idx }}][category]" class="form-control">
                        <option value="standard" {{ ($acc['category']??'')=='standard'?'selected':'' }}>Standard</option>
                        <option value="deluxe" {{ ($acc['category']??'')=='deluxe'?'selected':'' }}>Deluxe</option>
                        <option value="luxury" {{ ($acc['category']??'')=='luxury'?'selected':'' }}>Luxury</option>
                    </select>
                    <input type="number" name="accommodations[{{ $idx }}][price_per_person]" value="{{ $acc['price_per_person'] ?? 0 }}" placeholder="Extra Price" class="form-control" step="0.01">
                </div>
                <input type="text" name="accommodations[{{ $idx }}][room_type]" value="{{ $acc['room_type'] ?? '' }}" placeholder="Room type" class="form-control" style="margin-bottom:8px;">
                <button type="button" onclick="this.closest('.acc-row').remove()" class="btn btn-danger btn-xs"><i class="fas fa-trash"></i> Remove</button>
            </div>
            @endforeach
        </div>
    </div>
</div>
</div>

<script>
let inclusionCount = {{ count($inclusions ?? []) }};
let exclusionCount = {{ count($exclusions ?? []) }};
let itineraryCount = {{ count($itineraries ?? []) }};
let accommodationCount = {{ count($accommodations ?? []) }};

function addItem(type) {
    const count = type === 'inclusions' ? inclusionCount++ : exclusionCount++;
    const container = document.getElementById(type + '-container');
    const div = document.createElement('div');
    div.className = 'item-row';
    div.style.cssText = 'display:grid;grid-template-columns:1fr 1fr auto;gap:8px;margin-bottom:8px;';
    div.innerHTML = `
        <input type="text" name="${type}[${type === 'inclusions' ? inclusionCount-1 : exclusionCount-1}][item_de]" placeholder="Deutsch" class="form-control">
        <input type="text" name="${type}[${type === 'inclusions' ? inclusionCount-1 : exclusionCount-1}][item]" placeholder="English" class="form-control">
        <button type="button" onclick="this.closest('.item-row').remove()" class="btn btn-danger btn-sm"><i class="fas fa-times"></i></button>
    `;
    container.appendChild(div);
}

function addItinerary() {
    const container = document.getElementById('itineraries-container');
    const div = document.createElement('div');
    div.className = 'itin-row';
    div.style.cssText = 'border:1px solid #e2e8f0;border-radius:10px;padding:16px;margin-bottom:12px;';
    div.innerHTML = `
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">
            <div>
                <label class="form-label">Title (DE) - Day ${itineraryCount+1}</label>
                <input type="text" name="itineraries[${itineraryCount}][title_de]" class="form-control">
            </div>
            <div>
                <label class="form-label">Meals</label>
                <input type="text" name="itineraries[${itineraryCount}][meals]" class="form-control" placeholder="Frühstück, Mittagessen...">
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Description (DE)</label>
            <textarea name="itineraries[${itineraryCount}][description_de]" class="form-control" rows="3"></textarea>
        </div>
        <button type="button" onclick="this.closest('.itin-row').remove()" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Remove</button>
    `;
    container.appendChild(div);
    itineraryCount++;
}

function addAccommodation() {
    const container = document.getElementById('accommodations-container');
    const div = document.createElement('div');
    div.className = 'acc-row';
    div.style.cssText = 'border:1px solid #e2e8f0;border-radius:8px;padding:12px;margin-bottom:10px;';
    div.innerHTML = `
        <input type="text" name="accommodations[${accommodationCount}][name]" placeholder="Name" class="form-control" style="margin-bottom:8px;">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:8px;">
            <select name="accommodations[${accommodationCount}][category]" class="form-control">
                <option value="standard">Standard</option>
                <option value="deluxe">Deluxe</option>
                <option value="luxury">Luxury</option>
            </select>
            <input type="number" name="accommodations[${accommodationCount}][price_per_person]" placeholder="Extra Price" class="form-control" step="0.01" value="0">
        </div>
        <input type="text" name="accommodations[${accommodationCount}][room_type]" placeholder="Room type" class="form-control" style="margin-bottom:8px;">
        <button type="button" onclick="this.closest('.acc-row').remove()" class="btn btn-danger btn-xs"><i class="fas fa-trash"></i> Remove</button>
    `;
    container.appendChild(div);
    accommodationCount++;
}

// SEO counters
const seoTitleInput = document.querySelector('[name=seo_title_de]');
const seoDescInput = document.getElementById('seo-desc');
if(seoTitleInput) {
    seoTitleInput.addEventListener('input', () => {
        document.getElementById('seo-title-count').textContent = seoTitleInput.value.length + ' / 70';
    });
}
if(seoDescInput) {
    seoDescInput.addEventListener('input', () => {
        document.getElementById('seo-desc-count').textContent = seoDescInput.value.length + ' / 160';
    });
}

// ═══════════════════════════════════════════════════════
// FEATURED IMAGE PREVIEW
// ═══════════════════════════════════════════════════════
function previewFeatured(e) {
    const file = e.target.files[0];
    if (!file) return;
    const preview = document.getElementById('featured-preview');
    if (preview) {
        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';
        preview.style.width = '100%';
        preview.style.height = '160px';
        preview.style.objectFit = 'cover';
        preview.style.borderRadius = '10px';
        preview.style.marginBottom = '12px';
    }
}

// ═══════════════════════════════════════════════════════
// GALLERY IMAGES  drag & drop + file input preview
// ═══════════════════════════════════════════════════════
let galleryFileList = []; // accumulates selected files

function previewGalleryImages(files) {
    if (!files || files.length === 0) return;

    const grid = document.getElementById('gallery-preview-grid');
    const countEl = document.getElementById('gallery-new-count');
    const countNum = document.getElementById('gallery-new-count-num');
    const dropZone = document.getElementById('gallery-drop-zone');

    // Add new files to our accumulated list
    Array.from(files).forEach(file => {
        if (!file.type.startsWith('image/')) return;
        galleryFileList.push(file);

        const idx = galleryFileList.length - 1;
        const reader = new FileReader();
        reader.onload = function(e) {
            const card = document.createElement('div');
            card.id = 'new-gal-' + idx;
            card.style.cssText = 'position:relative;border-radius:10px;overflow:hidden;aspect-ratio:4/3;background:#f1f5f9;';

            const img = document.createElement('img');
            img.src = e.target.result;
            img.style.cssText = 'width:100%;height:100%;object-fit:cover;';
            card.appendChild(img);

            // Remove button
            const rmBtn = document.createElement('button');
            rmBtn.type = 'button';
            rmBtn.innerHTML = '<i class="fas fa-times"></i>';
            rmBtn.style.cssText = 'position:absolute;top:5px;right:5px;width:24px;height:24px;border-radius:50%;background:rgba(239,68,68,0.85);border:none;color:white;cursor:pointer;font-size:10px;display:flex;align-items:center;justify-content:center;';
            rmBtn.onclick = function() { removeNewGalleryImage(idx, card); };
            card.appendChild(rmBtn);

            // File size badge
            const badge = document.createElement('div');
            badge.style.cssText = 'position:absolute;bottom:5px;left:5px;background:rgba(0,0,0,0.6);color:white;font-size:9px;padding:2px 6px;border-radius:4px;';
            badge.textContent = (file.size / 1024 / 1024).toFixed(1) + ' MB';
            card.appendChild(badge);

            grid.appendChild(card);
        };
        reader.readAsDataURL(file);
    });

    // Rebuild the actual file input with updated file list
    rebuildGalleryInput();

    // Show grid & counter
    grid.style.display = 'grid';
    countEl.style.display = 'block';
    countNum.textContent = galleryFileList.filter(Boolean).length;

    // Update drop zone text
    dropZone.querySelector('p').textContent = 'Weitere Bilder hinzufügen oder hier ablegen';
}

function removeNewGalleryImage(idx, cardEl) {
    galleryFileList[idx] = null; // null-out removed entries
    cardEl.remove();

    rebuildGalleryInput();

    const remaining = galleryFileList.filter(Boolean).length;
    document.getElementById('gallery-new-count-num').textContent = remaining;
    if (remaining === 0) {
        document.getElementById('gallery-new-count').style.display = 'none';
    }
}

function rebuildGalleryInput() {
    // Create a DataTransfer to build a new FileList
    const dt = new DataTransfer();
    galleryFileList.filter(Boolean).forEach(f => dt.items.add(f));
    const input = document.getElementById('gallery-input');
    if (input) input.files = dt.files;
}

function handleGalleryDrop(e) {
    e.preventDefault();
    document.getElementById('gallery-drop-zone').style.borderColor = '#e2e8f0';
    const files = e.dataTransfer.files;
    previewGalleryImages(files);
}

// ─── Mark existing images for deletion ──────────────────
function markForDeletion(cb, galleryId) {
    const overlay = document.getElementById('del-overlay-' + galleryId);
    const card    = document.getElementById('gal-item-' + galleryId);
    const delBtn  = cb.closest('label').querySelector('.del-btn');

    if (cb.checked) {
        if (overlay) { overlay.style.display = 'flex'; }
        if (card)    { card.style.opacity = '0.5'; card.style.outline = '2px solid #ef4444'; }
        if (delBtn)  { delBtn.style.opacity = '1'; }
    } else {
        if (overlay) { overlay.style.display = 'none'; }
        if (card)    { card.style.opacity = '1'; card.style.outline = 'none'; }
        if (delBtn)  { delBtn.style.opacity = '0'; }
    }
}

// Hover to show delete button on existing images
document.querySelectorAll('#existing-gallery-grid > div').forEach(card => {
    const btn = card.querySelector('.del-btn');
    if (!btn) return;
    card.addEventListener('mouseenter', () => {
        const cb = card.querySelector('.gallery-delete-cb');
        if (cb && !cb.checked) btn.style.opacity = '1';
    });
    card.addEventListener('mouseleave', () => {
        const cb = card.querySelector('.gallery-delete-cb');
        if (cb && !cb.checked) btn.style.opacity = '0';
    });
    // clicking the del-btn toggles the checkbox
    btn.parentElement.addEventListener('click', () => {
        const cb = card.querySelector('.gallery-delete-cb');
        if (cb) { cb.checked = !cb.checked; cb.dispatchEvent(new Event('change')); }
    });
});
</script>
