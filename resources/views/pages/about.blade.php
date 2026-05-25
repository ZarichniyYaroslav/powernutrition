@extends('layout')

@section('page-title', 'Про нас')

@section('page-content')
<section class="hero" style="padding: 60px 0;">
    <div class="container text-center">
        <h1>Про PowerNutrition</h1>
        <p class="lead text-white-50">Енергія, сила та здоровʼя з 2018 року</p>
    </div>
</section>

<div class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Головна</a></li>
            <li class="breadcrumb-item active">Про нас</li>
        </ol>
    </nav>

    <section class="py-4">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h2>Наша історія</h2>
                <p>
                    PowerNutrition — український інтернет-магазин спортивного харчування,
                    заснований у 2018 році командою професійних спортсменів і нутриціологів.
                </p>
                <p>
                    За цей час ми зібрали асортимент із найкращих світових брендів:
                    Optimum Nutrition, BSN, Universal Nutrition, MyProtein, Scivation, Cellucor.
                    Кожен товар проходить ретельну перевірку оригінальності.
                </p>
                <p>
                    Наша місія — допомогти кожному клієнту досягти своїх спортивних цілей
                    за допомогою якісного та перевіреного харчування.
                </p>
            </div>
            <div class="col-md-6 text-center">
                <i class="bi bi-trophy-fill" style="font-size: 15rem; color: var(--primary-color); opacity: 0.2;"></i>
            </div>
        </div>
    </section>

    <section class="py-5">
        <h2 class="text-center mb-5">Чому обирають нас</h2>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3 text-center">
                <i class="bi bi-patch-check-fill" style="font-size: 3rem; color: var(--primary-color);"></i>
                <h5 class="mt-3">100% оригінал</h5>
                <p class="text-muted">Працюємо тільки з офіційними дистрибʼюторами</p>
            </div>
            <div class="col-md-6 col-lg-3 text-center">
                <i class="bi bi-people-fill" style="font-size: 3rem; color: var(--primary-color);"></i>
                <h5 class="mt-3">10 000+ клієнтів</h5>
                <p class="text-muted">Тисячі задоволених покупців по Україні</p>
            </div>
            <div class="col-md-6 col-lg-3 text-center">
                <i class="bi bi-award-fill" style="font-size: 3rem; color: var(--primary-color);"></i>
                <h5 class="mt-3">7 років досвіду</h5>
                <p class="text-muted">З 2018 року на ринку спортивного харчування</p>
            </div>
            <div class="col-md-6 col-lg-3 text-center">
                <i class="bi bi-chat-quote-fill" style="font-size: 3rem; color: var(--primary-color);"></i>
                <h5 class="mt-3">Експертна підтримка</h5>
                <p class="text-muted">Наші консультанти — практикуючі спортсмени</p>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light rounded-3 p-5">
        <h2 class="text-center mb-5">Наша команда</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center p-4">
                    <div class="mx-auto mb-3" style="width: 100px; height: 100px; border-radius: 50%;
                         background: linear-gradient(135deg, var(--primary-color), #ffc107);
                         display: flex; align-items: center; justify-content: center;
                         color: white; font-size: 2.5rem; font-weight: 700;">ЯК</div>
                    <h5>Ярослав К.</h5>
                    <p class="text-muted mb-0">Засновник, MS у спортивній нутриціології</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center p-4">
                    <div class="mx-auto mb-3" style="width: 100px; height: 100px; border-radius: 50%;
                         background: linear-gradient(135deg, var(--primary-color), #ffc107);
                         display: flex; align-items: center; justify-content: center;
                         color: white; font-size: 2.5rem; font-weight: 700;">ОП</div>
                    <h5>Олена П.</h5>
                    <p class="text-muted mb-0">Менеджер з якості, КМС з пауерліфтингу</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center p-4">
                    <div class="mx-auto mb-3" style="width: 100px; height: 100px; border-radius: 50%;
                         background: linear-gradient(135deg, var(--primary-color), #ffc107);
                         display: flex; align-items: center; justify-content: center;
                         color: white; font-size: 2.5rem; font-weight: 700;">МТ</div>
                    <h5>Михайло Т.</h5>
                    <p class="text-muted mb-0">Технічний директор, фітнес-тренер</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 text-center">
        <h2>Готові почати?</h2>
        <p class="lead text-muted">Обери своє ідеальне спортивне харчування вже сьогодні</p>
        <a href="{{ route('catalog.index') }}" class="btn btn-primary-custom btn-lg">До каталогу</a>
    </section>
</div>
@endsection
