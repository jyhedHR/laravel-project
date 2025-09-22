<div style="font-family: Arial, sans-serif; text-align: center; margin-top: 50px;">
    <h2> Hello there!</h2>

    <p style="font-size: 18px;">
        I’m <strong>{{ $age }}</strong> years old
        @if($interet)
            and I’m passionate about <strong>{{ $interet }}</strong>.
        @else
            and I’m still exploring my interests. 🚀
        @endif
    </p>


</div>

