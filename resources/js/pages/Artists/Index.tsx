import React from 'react';
import { Head, Link } from '@inertiajs/react';

export default function Index({ artists }: any) {
    return (
        <>
            <Head title="Artists" />

            <div className="p-6">
                <h1 className="mb-4 text-2xl font-bold">Artists</h1>

                <Link
                    href="/artists/create"
                    className="rounded bg-blue-600 px-4 py-2 text-white"
                >
                    Add Artist
                </Link>

                <table className="mt-6 w-full border">
                    <thead>
                        <tr className="bg-gray-100">
                            <th>Name</th>
                            <th>Age</th>
                            <th>Gender</th>
                            <th>Contact</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        {artists.data.map((artist: any) => (
                            <tr key={artist.id} className="border-t">
                                <td>{artist.name}</td>
                                <td>{artist.age}</td>
                                <td>{artist.gender}</td>
                                <td>{artist.contact}</td>
                                <td>{artist.current_status}</td>
                                <td>
                                    <Link
                                        href={`/artists/${artist.id}/edit`}
                                        className="mr-3 text-blue-600"
                                    >
                                        Edit
                                    </Link>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </>
    );
}
