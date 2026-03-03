import React from 'react';
import { useForm, router } from '@inertiajs/react';

export default function Create() {
    const { data, setData, post, processing, errors, reset } = useForm({
        name: '',
        age: '',
        gender: 'male',
        qualification: '',
        specialization: '',
        experience: '',
        contact: '',
        address: '',
        certification: [] as string[],
        current_status: 'employee',
        cv_path: null as File | null,
        profile_photo_path: null as File | null,
    });

    function submit(e: React.FormEvent) {
        e.preventDefault();

        post('/artists', {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => {
                reset();
                router.visit('/artists'); // redirect properly
            },
        });
    }

    function toggleCertification(value: string) {
        if (data.certification.includes(value)) {
            setData(
                'certification',
                data.certification.filter((v) => v !== value),
            );
        } else {
            setData('certification', [...data.certification, value]);
        }
    }

    return (
        <div className="mx-auto max-w-xl p-6">
            <h1 className="mb-6 text-2xl font-bold">Create Artist</h1>

            <form onSubmit={submit} className="space-y-4">
                {/* NAME */}
                <div>
                    <input
                        type="text"
                        placeholder="Name"
                        value={data.name}
                        onChange={(e) => setData('name', e.target.value)}
                        className="w-full border p-2"
                    />
                    {errors.name && (
                        <p className="text-sm text-red-500">{errors.name}</p>
                    )}
                </div>

                {/* AGE */}
                <div>
                    <input
                        type="number"
                        placeholder="Age"
                        value={data.age}
                        onChange={(e) => setData('age', e.target.value)}
                        className="w-full border p-2"
                    />
                    {errors.age && (
                        <p className="text-sm text-red-500">{errors.age}</p>
                    )}
                </div>

                {/* GENDER */}
                <div>
                    <select
                        title="test"
                        value={data.gender}
                        onChange={(e) => setData('gender', e.target.value)}
                        className="w-full border p-2"
                    >
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="other">Other</option>
                    </select>
                </div>

                {/* QUALIFICATION */}
                <div>
                    <input
                        type="text"
                        placeholder="Qualification"
                        value={data.qualification}
                        onChange={(e) =>
                            setData('qualification', e.target.value)
                        }
                        className="w-full border p-2"
                    />
                    {errors.qualification && (
                        <p className="text-sm text-red-500">
                            {errors.qualification}
                        </p>
                    )}
                </div>

                {/* SPECIALIZATION */}
                <input
                    type="text"
                    placeholder="Specialization"
                    value={data.specialization}
                    onChange={(e) => setData('specialization', e.target.value)}
                    className="w-full border p-2"
                />

                {/* EXPERIENCE */}
                <textarea
                    placeholder="Experience"
                    value={data.experience}
                    onChange={(e) => setData('experience', e.target.value)}
                    className="w-full border p-2"
                />

                {/* CONTACT */}
                <div>
                    <input
                        type="text"
                        placeholder="Contact"
                        value={data.contact}
                        onChange={(e) => setData('contact', e.target.value)}
                        className="w-full border p-2"
                    />
                    {errors.contact && (
                        <p className="text-sm text-red-500">{errors.contact}</p>
                    )}
                </div>

                {/* ADDRESS */}
                <textarea
                    placeholder="Address"
                    value={data.address}
                    onChange={(e) => setData('address', e.target.value)}
                    className="w-full border p-2"
                />

                {/* CERTIFICATION */}
                <div>
                    <label className="mb-2 block font-bold">
                        Certifications
                    </label>
                    <div className="flex gap-4">
                        {['TTB', 'SDC', 'Others'].map((cert) => (
                            <label
                                key={cert}
                                className="flex items-center gap-1"
                            >
                                <input
                                    type="checkbox"
                                    checked={data.certification.includes(cert)}
                                    onChange={() => toggleCertification(cert)}
                                />
                                {cert}
                            </label>
                        ))}
                    </div>
                </div>

                {/* STATUS */}
                <div>
                    <select
                        title="test"
                        value={data.current_status}
                        onChange={(e) =>
                            setData('current_status', e.target.value)
                        }
                        className="w-full border p-2"
                    >
                        <option value="own_business">Own Business</option>
                        <option value="employee">Employee</option>
                        <option value="other">Other</option>
                    </select>
                    {errors.current_status && (
                        <p className="text-sm text-red-500">
                            {errors.current_status}
                        </p>
                    )}
                </div>

                {/* FILES */}
                <input
                    title="test"
                    type="file"
                    onChange={(e) =>
                        setData('cv_path', e.target.files?.[0] ?? null)
                    }
                />

                <input
                    title="test"
                    type="file"
                    onChange={(e) =>
                        setData(
                            'profile_photo_path',
                            e.target.files?.[0] ?? null,
                        )
                    }
                />

                {/* SUBMIT */}
                <button
                    type="submit"
                    disabled={processing}
                    className="w-full rounded bg-green-600 p-2 text-white disabled:opacity-50"
                >
                    {processing ? 'Saving...' : 'Save Artist'}
                </button>
            </form>
        </div>
    );
}
