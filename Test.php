<?php

require __DIR__ . '/Words.php';

use PHPUnit\Framework\TestCase;

class Test extends TestCase
{
    public function testReverseAWords() {
        $this->assertEquals('Tac', Words::getReversed('Cat'));
        $this->assertEquals('Ьшым', Words::getReversed('Мышь'));
        $this->assertEquals('esuOh', Words::getReversed('houSe'));
        $this->assertEquals('tnAhPele', Words::getReversed('elEpHant'));
        $this->assertEquals('tac,', Words::getReversed('cat,'));
        $this->assertEquals('Амиз:', Words::getReversed('Зима:'));
        $this->assertEquals("si 'dloc' won", Words::getReversed("is 'cold' now"));
        $this->assertEquals('отэ «Кат» "отсорп"', Words::getReversed('это «Так» "просто"'));
        $this->assertEquals('driht-trap', Words::getReversed('third-part'));
        $this->assertEquals('nac`t', Words::getReversed('can`t'));
        $this->assertEquals('úùóòîíìéèàÚÙÓÒÎÍÌÉÈÀ', Words::getReversed('àèéìíîòóùúÀÈÉÌÍÎÒÓÙÚ'));
        $this->assertEquals('отэ «Кат» "отсорп" nac`t driht-trap úùóòîíìéèàÚÙÓÒÎÍÌÉÈÀ', Words::getReversed('это «Так» "просто" can`t third-part àèéìíîòóùúÀÈÉÌÍÎÒÓÙÚ'));
    }
}
