<div class="category-item">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <h5 class="mb-1">
                {{ $categoria->categoria_nombre }}
                @if(!$categoria->estado)
                    <span class="badge bg-secondary">Inactiva</span>
                @endif
            </h5>
            
            @if($categoria->descripcion)
                <p class="text-muted mb-2">{{ Str::limit($categoria->descripcion, 100) }}</p>
            @endif

            <div class="category-stats">
                <span class="badge bg-info text-dark category-badge">
                    <i class="fas fa-box"></i> {{ $categoria->productos_count }} productos
                </span>

                @if($categoria->children_count > 0)
                    <span class="badge bg-success text-dark category-badge">
                        <i class="fas fa-sitemap"></i> {{ $categoria->children_count }} subcategorías
                    </span>
                @endif

                @if($categoria->parent)
                    <span class="badge bg-warning text-dark category-badge">
                        <i class="fas fa-level-up-alt"></i> Padre: {{ $categoria->parent->categoria_nombre }}
                    </span>
                @else
                    <span class="badge bg-primary category-badge">
                        <i class="fas fa-star"></i> Categoría Principal
                    </span>
                @endif
            </div>
        </div>

        <div class="category-actions">
            <div class="btn-group">
                <a href="{{ route('admin.categorias.show', $categoria->categoria_id) }}" 
                   class="btn btn-info btn-sm" title="Ver">
                    <i class="fas fa-eye"></i>
                </a>
                <a href="{{ route('admin.categorias.edit', $categoria->categoria_id) }}" 
                   class="btn btn-warning btn-sm" title="Editar">
                    <i class="fas fa-edit"></i>
                </a>

                @if($categoria->productos_count == 0 && $categoria->children_count == 0)
                    <form action="{{ route('admin.categorias.destroy', $categoria->categoria_id) }}" 
                          method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" 
                                onclick="return confirm('¿Eliminar esta categoría?')" title="Eliminar">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                @endif

                @if($categoria->productos_count > 0)
                <a href="{{ route('admin.categorias.productos', $categoria->categoria_id) }}" 
   class="btn btn-primary btn-sm" title="Ver Productos">
   <i class="fas fa-boxes"></i>
</a>

                @endif
            </div>
        </div>
    </div>

    <!-- Subcategorías -->
    @if($categoria->children->count() > 0)
        <div class="children">
            @foreach($categoria->children as $child)
                @include('admin.categorias.partials.category-item', ['categoria' => $child, 'nivel' => $nivel + 1])
            @endforeach
        </div>
    @endif
</div>
