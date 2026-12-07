import { describe, it, expect } from 'vitest';
import { calculateTotal } from './calculateTotal';

describe('calculateTotal', () => {

    it('should calculate the total price of items', () => {
        const items = [
            { price: 100 },
            { price: 200 },
            { price: 300 },
        ];

        expect(calculateTotal(items)).toBe(600);
    })

})