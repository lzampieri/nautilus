import { useForm } from '@inertiajs/react';

export default function Register() {
    const {data, setData, post, errors, processing} = useForm({ username: '', email: '' });

    function submit(event) {
        event.preventDefault();
        post(route('register'));
    }

    return (
        <main className="flex min-h-screen items-center justify-center">
            <form className="space-y-4" onSubmit={submit}>
                <div>
                    <label className="mb-1 block" htmlFor="username">
                        Username
                    </label>
                    <input
                        className="rounded border px-3 py-2"
                        value={data.username}
                        onChange={(event) =>
                            setData('username', event.target.value)
                        }
                    />
                    {errors.username && (
                        <p>{errors.username}</p>
                    )}
                </div>

                <div>
                    <label className="mb-1 block" htmlFor="email">
                        Indirizzo mail
                    </label>
                    <input
                        className="rounded border px-3 py-2"
                        type="email"
                        value={data.email}
                        onChange={(event) =>
                            setData('email', event.target.value)
                        }
                    />
                    {errors.email && <p>{errors.email}</p>}
                </div>

                <button
                    className="rounded border px-4 py-2"
                    disabled={processing}
                    type="submit"
                >
                    Registrati
                </button>
            </form>
        </main>
    );
}
