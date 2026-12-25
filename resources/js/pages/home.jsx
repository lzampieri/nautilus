import { Link, router, usePage } from '@inertiajs/react';

export default function Home() {
    const { auth } = usePage().props;

    return (
        <main className="flex min-h-screen items-center justify-center">
            {auth?.user ? (
                <section className="space-y-4 text-center">
                    <p>Accesso effettuato come {auth.user.username}</p>
                    <button
                        className="rounded border px-4 py-2"
                        onClick={() => router.post('/auth/logout')}
                    >
                        Esci
                    </button>
                </section>
            ) : (
                <a
                    className="rounded border px-4 py-2"
                    href={route("auth.login")}
                >
                    Accedi con Google
                </a>
            )}

            <Link href={route("register")}>Registrati</Link>
        </main>
    );
}
