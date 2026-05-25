@extends('layout')

@section('page-title', 'Контакти')

@section('page-content')
<div class="container py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Головна</a></li>
            <li class="breadcrumb-item active">Контакти</li>
        </ol>
    </nav>

    <h1 class="mb-4">Контакти</h1>
    <p class="lead text-muted mb-5">Звʼяжіться з нами зручним для вас способом — ми завжди раді допомогти</p>

    <div class="row g-4 mb-5">
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm text-center h-100">
                <div class="card-body">
                    <i class="bi bi-telephone-fill" style="font-size: 2.5rem; color: var(--primary-color);"></i>
                    <h5 class="mt-3">Телефон</h5>
                    <p class="mb-1"><a href="tel:+380671234567" class="text-decoration-none text-dark">+380 (67) 123-45-67</a></p>
                    <p class="mb-0"><a href="tel:+380501234567" class="text-decoration-none text-dark">+380 (50) 123-45-67</a></p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm text-center h-100">
                <div class="card-body">
                    <i class="bi bi-envelope-fill" style="font-size: 2.5rem; color: var(--primary-color);"></i>
                    <h5 class="mt-3">Email</h5>
                    <p class="mb-1"><a href="mailto:info@powernutrition.ua" class="text-decoration-none text-dark">info@powernutrition.ua</a></p>
                    <p class="mb-0"><a href="mailto:support@powernutrition.ua" class="text-decoration-none text-dark">support@powernutrition.ua</a></p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm text-center h-100">
                <div class="card-body">
                    <i class="bi bi-geo-alt-fill" style="font-size: 2.5rem; color: var(--primary-color);"></i>
                    <h5 class="mt-3">Адреса</h5>
                    <p class="mb-0">м. Хмельницький<br>вул. Інститутська, 11<br>офіс 304</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm text-center h-100">
                <div class="card-body">
                    <i class="bi bi-clock-fill" style="font-size: 2.5rem; color: var(--primary-color);"></i>
                    <h5 class="mt-3">Графік</h5>
                    <p class="mb-1">Пн-Пт: 9:00 — 19:00</p>
                    <p class="mb-0">Сб-Нд: 10:00 — 17:00</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h3 class="mb-4"><i class="bi bi-chat-dots"></i> Напишіть нам</h3>

                    <form method="POST" action="{{ route('contacts.send') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Ваше імʼя *</label>
                                <input type="text" name="name"
                                       class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                                       value="{{ old('name') }}">
                                @foreach($errors->get('name') as $e)
                                    <div class="invalid-feedback">{{ $e }}</div>
                                @endforeach
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email *</label>
                                <input type="email" name="email"
                                       class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                                       value="{{ old('email') }}">
                                @foreach($errors->get('email') as $e)
                                    <div class="invalid-feedback">{{ $e }}</div>
                                @endforeach
                            </div>
                            <div class="col-12">
                                <label class="form-label">Повідомлення *</label>
                                <textarea name="message" rows="5"
                                          class="form-control {{ $errors->has('message') ? 'is-invalid' : '' }}">{{ old('message') }}</textarea>
                                @foreach($errors->get('message') as $e)
                                    <div class="invalid-feedback">{{ $e }}</div>
                                @endforeach
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary-custom btn-lg">
                                    <i class="bi bi-send"></i> Надіслати повідомлення
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h3 class="mb-4"><i class="bi bi-question-circle"></i> Часті питання</h3>
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#faq1">
                                    Як швидко доставляється замовлення?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">Зазвичай 1-3 робочих дні Новою Поштою. Курʼєром по Хмельницькому — день у день.</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#faq2">
                                    Чи можна повернути товар?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">Так, протягом 14 днів за умови збереження упаковки.</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#faq3">
                                    Як перевірити оригінальність товару?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">Кожен товар має унікальний код виробника, який можна перевірити на офіційному сайті бренду.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
