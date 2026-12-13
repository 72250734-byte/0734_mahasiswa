using System;

class Program
{
    static void Main(string[] args)
    {
        Console.Write("Data sebelum : ");
        int[] data = { 9, 8, 7, 6, 5, 4, 3, 2, 1 };
        for (int i = 0; i < data.Length; i++)
        {
            Console.Write(" " + data[i]);
        }
        Console.WriteLine();
        for (int putaran = 0; putaran < data.Length - 1; putaran++)

        
        {
            // Perbaikan ada di batas loop: data.Length - 1 - putaran
            for (int banding = 0; banding < data.Length - 1 - putaran; banding++)
            {
                if (data[banding] > data[banding + 1])
                {
                    int titip = data[banding];
                    data[banding] = data[banding + 1];
                    data[banding + 1] = titip;
                }

            }

        }
        Console.Write();
        Console.Write("Data setelah di ubah : ");
        for (int j = 0; j < data.Length; j++)
        {
            Console.Write(data[j] + " ");
        }
        Console.WriteLine();
    }

    
}