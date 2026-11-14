<x-layouts.app title="Tu Carrito">
    <div class="cart-page-layout">
        <div class="cart-page-header">
            <h1>Tu Carrito</h1>
            <a href="{{ route('products.index') }}" class="btn btn-outline btn-sm">Seguir comprando</a>
        </div>

        @if(count($products) > 0)
            <div class="cart-list">
                @foreach($products as $item)
                    <div class="cart-list-item">
                        <img src="{{ $item['product']->image }}" alt="{{ $item['product']->name }}" class="cart-list-img">

                        <div class="cart-list-details">
                            <h3>{{ $item['product']->name }}</h3>
                            <p>€{{ number_format($item['product']->price, 2) }} x {{ $item['quantity'] }}</p>
                        </div>

                        <div class="cart-list-subtotal">
                            €{{ number_format($item['subtotal'], 2) }}
                        </div>

                        <div class="cart-list-actions">
                            {{-- Formulario para eliminar el producto del carrito --}}
                            <form action="{{ route('cart.remove', $item['product']) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-remove">Eliminar</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Resumen de totales --}}
            <div class="cart-summary-wrapper">
                <div class="cart-summary">
                    <div class="summary-row">
                        <span>Subtotal:</span>
                        <span>€{{ number_format($total, 2) }}</span>
                    </div>
                    <div class="summary-row">
                        <span>Envío:</span>
                        <span>Gratis</span>
                    </div>
                    <div class="summary-row total">
                        <span>Total:</span>
                        <span>€{{ number_format($total, 2) }}</span>
                    </div>
                </div>

                <button class="btn btn-primary btn-full-width">Proceder al pago</button>
            </div>
        @else
            <div class="cart-empty">
                <p class="empty-cart-text">Tu carrito está vacío.</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary">Ir al catálogo</a>
            </div>
        @endif
    </div>
</x-layouts.app>
